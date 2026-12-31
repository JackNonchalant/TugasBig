<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DonationItem;
use App\Models\ItemClaim;
use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminClaimController extends Controller
{
    /**
     * Panel daftar permohonan klaim untuk Tim Posko Transit (PBI-024).
     */
    public function index(Request $request): View
    {
        $activeStatus = (string) $request->query('status', '');
        $search = trim((string) $request->query('q', ''));

        $query = ItemClaim::with(['donationItem.donor', 'beneficiary', 'verifier']);

        if (in_array($activeStatus, ItemClaim::STATUSES, true)) {
            $query->where('status', $activeStatus);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_permohonan', 'like', "%{$search}%")
                    ->orWhereHas('donationItem', function ($itemQuery) use ($search) {
                        $itemQuery->where('nama_barang', 'like', "%{$search}%");
                    })
                    ->orWhereHas('beneficiary', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $claims = $query
            ->orderByRaw('CASE WHEN status = ? THEN 0 ELSE 1 END', [ItemClaim::STATUS_MENUNGGU])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $statusCounts = [
            'semua' => ItemClaim::count(),
            'menunggu' => ItemClaim::where('status', ItemClaim::STATUS_MENUNGGU)->count(),
            'disetujui' => ItemClaim::where('status', ItemClaim::STATUS_DISETUJUI)->count(),
            'ditolak' => ItemClaim::where('status', ItemClaim::STATUS_DITOLAK)->count(),
        ];

        return view('admin.claims.index', compact('claims', 'statusCounts', 'activeStatus', 'search'));
    }

    /**
     * Detail permohonan klaim beserta berkas bukti & catatan urgensi penuh.
     */
    public function show(int $id): View
    {
        $claim = ItemClaim::with(['donationItem.donor', 'beneficiary', 'verifier', 'distribution'])
            ->findOrFail($id);

        return view('admin.claims.show', compact('claim'));
    }

    /**
     * Verifikasi permohonan klaim (Setujui atau Tolak & Lepaskan Kuota).
     */
    public function verify(Request $request, int $id): RedirectResponse
    {
        if ($request->has('catatan_verifikasi') && $request->input('catatan_verifikasi') !== null) {
            $normalized = str_replace(["\r\n", "\r"], "\n", trim((string) $request->input('catatan_verifikasi')));
            $request->merge(['catatan_verifikasi' => $normalized === '' ? null : $normalized]);
        }

        $validated = $request->validate([
            'action' => ['required', Rule::in(['approve', 'reject'])],
            'catatan_verifikasi' => ['nullable', 'string', 'max:500'],
        ], [
            'action.required' => 'Tindakan verifikasi wajib dipilih.',
            'action.in' => 'Tindakan verifikasi tidak valid.',
            'catatan_verifikasi.max' => 'Catatan verifikasi maksimal 500 karakter.',
        ]);

        try {
            $claim = DB::transaction(function () use ($id, $validated) {
                $claim = ItemClaim::whereKey($id)->lockForUpdate()->firstOrFail();

                if (!$claim->isPending()) {
                    throw ValidationException::withMessages([
                        'action' => 'Permohonan klaim ini sudah pernah diverifikasi sebelumnya.',
                    ]);
                }

                $item = DonationItem::whereKey($claim->donation_item_id)->lockForUpdate()->first();

                if ($validated['action'] === 'approve') {
                    $claim->status = ItemClaim::STATUS_DISETUJUI;
                } else {
                    $claim->status = ItemClaim::STATUS_DITOLAK;

                    // Kembalikan kuota yang terkunci agar bisa diklaim penerima lain
                    if ($item) {
                        $newLocked = max(0, (int) $item->jumlah_dikunci - (int) $claim->jumlah_diklaim);
                        $item->jumlah_dikunci = $newLocked;

                        if ($item->status === 'diproses' && ((int) $item->jumlah - $newLocked) > 0) {
                            $item->status = 'tersedia';
                        }

                        $item->save();
                    }
                }

                $claim->verified_by = Auth::id();
                $claim->verified_at = now();
                $claim->catatan_verifikasi = $validated['catatan_verifikasi'] ?? null;
                $claim->save();

                return $claim;
            });
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        } catch (\Throwable $e) {
            Log::error('Gagal memverifikasi permohonan klaim: ' . $e->getMessage());

            return back()->with('error', 'Terjadi kendala saat memproses verifikasi klaim.');
        }

        // Kirim notifikasi hasil verifikasi ke Penerima Manfaat
        try {
            $claim->loadMissing('donationItem');
            $itemName = $claim->donationItem->nama_barang ?? 'Barang Donasi';
            $isApproved = $claim->isApproved();

            Notification::create([
                'user_id' => $claim->beneficiary_id,
                'title' => $isApproved ? 'Permohonan Klaim Disetujui' : 'Permohonan Klaim Ditolak',
                'message' => $isApproved
                    ? "Permohonan {$claim->nomor_permohonan} untuk {$itemName} telah disetujui Tim Posko Transit."
                    : "Permohonan {$claim->nomor_permohonan} untuk {$itemName} ditolak oleh Tim Posko Transit." . ($claim->catatan_verifikasi ? " Alasan: {$claim->catatan_verifikasi}" : ''),
                'type' => $isApproved ? 'success' : 'warning',
                'related_type' => ItemClaim::class,
                'related_id' => $claim->id,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Gagal membuat notifikasi hasil verifikasi klaim: ' . $e->getMessage());
        }

        $message = $claim->isApproved()
            ? "Permohonan {$claim->nomor_permohonan} berhasil disetujui. Kuota barang tetap dikunci untuk proses penyaluran."
            : "Permohonan {$claim->nomor_permohonan} ditolak dan kuota barang ({$claim->jumlah_diklaim} unit) telah dikembalikan.";

        return redirect()
            ->route('admin.claims.show', $claim->id)
            ->with('success', $message);
    }
}