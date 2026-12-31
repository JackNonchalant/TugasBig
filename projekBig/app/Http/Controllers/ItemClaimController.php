<?php

namespace App\Http\Controllers;

use App\Models\DonationItem;
use App\Models\ItemClaim;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ItemClaimController extends Controller
{
    /**
     * Riwayat permohonan klaim milik Penerima Manfaat yang sedang login.
     */
    public function index(): View
    {
        $claims = ItemClaim::with(['donationItem.donor', 'verifier'])
            ->where('beneficiary_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('claims.index', compact('claims'));
    }

    /**
     * Form pengajuan klaim barang (PBI-022, PBI-023, PBI-024).
     */
    public function create(int $id): View|RedirectResponse
    {
        $item = DonationItem::with('donor')->findOrFail($id);

        if (!$item->isClaimable()) {
            return redirect()
                ->route('items.show', $item->id)
                ->with('error', 'Barang ini sedang tidak tersedia atau seluruh kuotanya sedang dikunci.');
        }

        return view('claims.create', compact('item'));
    }

    /**
     * Simpan permohonan klaim dengan unggah bukti privat & DB Transaction Locking.
     */
    public function store(Request $request, int $id): RedirectResponse
    {
        // Normalisasi baris baru agar hitungan panjang catatan sesuai penghitung browser
        if ($request->has('catatan_kebutuhan') && $request->input('catatan_kebutuhan') !== null) {
            $normalized = str_replace(["\r\n", "\r"], "\n", trim((string) $request->input('catatan_kebutuhan')));
            $request->merge(['catatan_kebutuhan' => $normalized === '' ? null : $normalized]);
        }

        $validated = $request->validate([
            'jumlah_diklaim' => ['required', 'integer', 'min:1'],
            'dokumen_bukti' => ['required', 'file', 'mimes:pdf,jpg,jpeg', 'max:5120'],
            'catatan_kebutuhan' => ['nullable', 'string', 'max:' . ItemClaim::MAX_CATATAN_LENGTH],
        ], [
            'jumlah_diklaim.required' => 'Jumlah unit yang diklaim wajib diisi.',
            'jumlah_diklaim.integer' => 'Jumlah unit harus berupa angka bulat.',
            'jumlah_diklaim.min' => 'Jumlah unit minimal 1.',
            'dokumen_bukti.required' => 'Dokumen bukti kebutuhan (SKTM/surat sekolah/panti) wajib diunggah.',
            'dokumen_bukti.file' => 'Berkas bukti kebutuhan tidak valid.',
            'dokumen_bukti.mimes' => 'Format dokumen bukti harus PDF atau JPG/JPEG.',
            'dokumen_bukti.max' => 'Ukuran dokumen bukti maksimal 5 MB.',
            'catatan_kebutuhan.max' => 'Catatan keterangan kebutuhan maksimal ' . ItemClaim::MAX_CATATAN_LENGTH . ' karakter.',
        ]);

        $file = $request->file('dokumen_bukti');
        $originalName = $file->getClientOriginalName();
        $storedPath = Storage::disk('local')->putFile('claim-documents', $file);

        if (!$storedPath) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan berkas bukti kebutuhan. Silakan coba lagi.');
        }

        try {
            $claim = DB::transaction(function () use ($id, $validated, $storedPath, $originalName) {
                // Row-level lock untuk mencegah race condition / over-claim kuota (PBI-023)
                $item = DonationItem::whereKey($id)->lockForUpdate()->firstOrFail();

                if (strtolower($item->status) !== 'tersedia') {
                    throw ValidationException::withMessages([
                        'jumlah_diklaim' => 'Barang ini sudah tidak berstatus tersedia untuk diklaim.',
                    ]);
                }

                $sisaKuota = max(0, (int) $item->jumlah - (int) $item->jumlah_dikunci);
                $jumlahDiklaim = (int) $validated['jumlah_diklaim'];

                if ($sisaKuota < $jumlahDiklaim) {
                    throw ValidationException::withMessages([
                        'jumlah_diklaim' => "Kuota barang tidak mencukupi. Sisa kuota tersedia saat ini: {$sisaKuota} unit.",
                    ]);
                }

                // Kunci kuota secara instan tanpa mengurangi kolom jumlah donasi asli
                $newLocked = (int) $item->jumlah_dikunci + $jumlahDiklaim;
                $item->jumlah_dikunci = $newLocked;

                if ($newLocked >= (int) $item->jumlah) {
                    $item->status = 'diproses';
                }

                $item->save();

                return ItemClaim::create([
                    'nomor_permohonan' => ItemClaim::generateNomorPermohonan(),
                    'donation_item_id' => $item->id,
                    'beneficiary_id' => Auth::id(),
                    'jumlah_diklaim' => $jumlahDiklaim,
                    'dokumen_bukti' => $storedPath,
                    'dokumen_nama_asli' => $originalName,
                    'catatan_kebutuhan' => $validated['catatan_kebutuhan'] ?? null,
                    'status' => ItemClaim::STATUS_MENUNGGU,
                ]);
            });
        } catch (\Throwable $e) {
            // Hapus berkas jika transaksi gagal agar tidak menyisakan file yatim
            Storage::disk('local')->delete($storedPath);

            if ($e instanceof ValidationException) {
                throw $e;
            }

            Log::error('Gagal menyimpan permohonan klaim barang: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Terjadi kendala saat memproses permohonan klaim. Silakan coba kembali.');
        }

        // Kirim notifikasi secara aman (tidak menggagalkan transaksi klaim)
        $this->sendClaimCreatedNotifications($claim);

        return redirect()
            ->route('claims.show', $claim->id)
            ->with('success', "Permohonan klaim berhasil diajukan dengan nomor {$claim->nomor_permohonan}. Kuota barang telah dikunci dan menunggu verifikasi Tim Posko Transit.");
    }

    /**
     * Detail permohonan klaim milik Penerima Manfaat.
     */
    public function show(ItemClaim $claim): View
    {
        abort_unless($claim->beneficiary_id === Auth::id(), 403);

        $claim->load(['donationItem.donor', 'verifier', 'distribution']);

        return view('claims.show', compact('claim'));
    }

    /**
     * Akses privat berkas bukti kebutuhan (khusus pemilik klaim & Admin Posko Transit).
     */
    public function document(Request $request, ItemClaim $claim): Response
    {
        $user = Auth::user();
        abort_unless($user && ($user->isAdmin() || $claim->beneficiary_id === $user->id), 403);

        $disk = Storage::disk('local');
        abort_unless($claim->dokumen_bukti && $disk->exists($claim->dokumen_bukti), 404, 'Berkas dokumen bukti tidak ditemukan.');

        $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $claim->dokumen_nama_asli ?: basename($claim->dokumen_bukti));

        if ($request->boolean('download')) {
            return $disk->download($claim->dokumen_bukti, $safeName);
        }

        return $disk->response($claim->dokumen_bukti, $safeName);
    }

    /**
     * Kirim notifikasi ke penerima manfaat dan seluruh admin Posko Transit.
     */
    private function sendClaimCreatedNotifications(ItemClaim $claim): void
    {
        try {
            $claim->loadMissing(['donationItem', 'beneficiary']);
            $itemName = $claim->donationItem->nama_barang ?? 'Barang Donasi';
            $beneficiaryName = $claim->beneficiary->name ?? 'Penerima Manfaat';

            Notification::create([
                'user_id' => $claim->beneficiary_id,
                'title' => 'Permohonan Klaim Diajukan',
                'message' => "Permohonan {$claim->nomor_permohonan} untuk {$itemName} ({$claim->jumlah_diklaim} unit) telah dikirim dan sedang menunggu verifikasi Tim Posko Transit.",
                'type' => 'info',
                'related_type' => ItemClaim::class,
                'related_id' => $claim->id,
            ]);

            $admins = User::where('role', 'admin')->get(['id']);
            foreach ($admins as $admin) {
                Notification::create([
                    'user_id' => $admin->id,
                    'title' => 'Permohonan Klaim Baru Masuk',
                    'message' => "{$beneficiaryName} mengajukan klaim {$claim->nomor_permohonan} untuk {$itemName} ({$claim->jumlah_diklaim} unit).",
                    'type' => 'info',
                    'related_type' => ItemClaim::class,
                    'related_id' => $claim->id,
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('Gagal membuat notifikasi klaim baru: ' . $e->getMessage());
        }
    }
}