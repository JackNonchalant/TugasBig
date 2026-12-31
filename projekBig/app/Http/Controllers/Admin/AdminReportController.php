<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Distribution;
use App\Models\DonationItem;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class AdminReportController extends Controller
{
    /**
     * PBI-034: Agregasi statistik KPI secara otomatis berdasarkan data aktif & transaksi selesai ('Disalurkan').
     */
    public static function buildKpiStats(): array
    {
        $completedDistributions = Distribution::where('status', 'Disalurkan')
            ->with('donationItem')
            ->get();

        return [
            'barang_tersedia'        => DonationItem::available()->count(),
            'unit_tersedia'          => (int) DonationItem::available()->sum('jumlah'),
            'barang_tersalurkan'     => $completedDistributions->count(),
            'unit_tersalurkan'       => (int) $completedDistributions->sum(fn ($d) => (int) ($d->donationItem->jumlah ?? 0)),
            'total_penerima_manfaat' => User::where('role', 'beneficiary')->count(),
            'penerima_terbantu'      => Distribution::where('status', 'Disalurkan')
                ->whereNotNull('beneficiary_id')
                ->distinct('beneficiary_id')
                ->count('beneficiary_id'),
        ];
    }

    /**
     * PBI-034: Endpoint JSON agregasi KPI untuk pembaruan otomatis dashboard Admin.
     */
    public function stats(): JsonResponse
    {
        return response()->json([
            'kpi'          => self::buildKpiStats(),
            'generated_at' => now()->toIso8601String(),
        ]);
    }

    /**
     * PBI-036: Generate & unduh laporan penyaluran berformat PDF.
     */
    public function downloadPdf(): Response
    {
        $kpi = self::buildKpiStats();

        $distributions = Distribution::with(['donationItem.donor', 'beneficiary', 'processor'])
            ->where('status', 'Disalurkan')
            ->orderByDesc('distributed_at')
            ->orderByDesc('updated_at')
            ->get();

        $issuedAt = now();

        $pdf = Pdf::loadView('admin.reports.distributions-pdf', compact('kpi', 'distributions', 'issuedAt'))
            ->setPaper('a4', 'portrait');

        $filename = 'laporan-penyaluran-pojokberbagi-' . $issuedAt->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }
}
