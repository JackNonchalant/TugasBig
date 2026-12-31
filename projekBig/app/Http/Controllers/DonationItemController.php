<?php

namespace App\Http\Controllers;

use App\Models\DonationItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DonationItemController extends Controller
{
    /**
     * Show the form for creating a new donation item.
     * Ambil dan tampilkan daftar lokasi posko transit yang dapat dipilih (PBI-003).
     */
    public function create(): View
    {
        $kategoriList = [
            'Buku & Alat Tulis',
            'Buku Pelajaran & Referensi',
            'Seragam & Sepatu Sekolah',
            'Perangkat Elektronik & Belajar',
            'Tas & Perlengkapan Belajar',
            'Alat Peraga & Praktikum',
            'Lainnya',
        ];

        $kondisiList = [
            'Baru',
            'Sangat Baik',
            'Layak Pakai',
        ];

        $poskoList = DonationItem::getPoskoTransitList();

        return view('items.create', compact('kategoriList', 'kondisiList', 'poskoList'));
    }

    /**
     * Store a newly created donation item in storage.
     * Validasi tanggal penyerahan dan pilihan lokasi posko sebelum data disimpan (PBI-003).
     */
    public function store(Request $request): RedirectResponse
    {
        $poskoNames = array_keys(DonationItem::getPoskoTransitList());

        $validated = $request->validate([
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'kondisi' => ['required', 'string', 'in:Baru,Sangat Baik,Layak Pakai'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:10000'],
            'lokasi_posko' => ['required', 'string', Rule::in($poskoNames)],
            'tanggal_penyerahan' => ['required', 'date', 'after_or_equal:today'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'nama_barang.required' => 'Nama barang donasi wajib diisi.',
            'kategori.required' => 'Kategori barang wajib dipilih.',
            'deskripsi.required' => 'Deskripsi barang wajib diisi secara jelas.',
            'kondisi.required' => 'Kondisi barang wajib dipilih.',
            'kondisi.in' => 'Kondisi barang harus Baru, Sangat Baik, atau Layak Pakai.',
            'jumlah.required' => 'Jumlah barang wajib diisi.',
            'jumlah.integer' => 'Jumlah barang harus berupa angka.',
            'jumlah.min' => 'Jumlah barang minimal 1 buah/paket.',
            'lokasi_posko.required' => 'Titik lokasi posko transit terdekat wajib dipilih.',
            'lokasi_posko.in' => 'Lokasi posko transit yang dipilih tidak valid.',
            'tanggal_penyerahan.required' => 'Jadwal tanggal penyerahan barang wajib diisi.',
            'tanggal_penyerahan.date' => 'Format tanggal penyerahan tidak valid.',
            'tanggal_penyerahan.after_or_equal' => 'Tanggal penyerahan tidak boleh sebelum hari ini.',
            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.mimes' => 'Format foto harus berupa jpeg, jpg, png, atau webp.',
            'foto.max' => 'Ukuran foto maksimal adalah 2MB.',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('donations', 'public');
        }

        $item = DonationItem::create([
            'user_id' => Auth::id(),
            'nama_barang' => $validated['nama_barang'],
            'kategori' => $validated['kategori'],
            'deskripsi' => $validated['deskripsi'],
            'kondisi' => $validated['kondisi'],
            'jumlah' => $validated['jumlah'],
            'foto' => $fotoPath,
            'lokasi_posko' => $validated['lokasi_posko'],
            'tanggal_penyerahan' => $validated['tanggal_penyerahan'],
            'jadwal_penyerahan' => $validated['tanggal_penyerahan'],
            'status' => 'Menunggu Verifikasi Transit',
        ]);

        return redirect()
            ->route('items.show', $item->id)
            ->with('success', 'Barang donasi pendidikan beserta jadwal penyerahan ke posko transit berhasil diposting dan menunggu verifikasi Tim Posko Transit!');
    }

    /**
     * Display the specified donation item detail (termasuk lokasi posko & jadwal penyerahan).
     */
    public function show($id): View
    {
        $item = DonationItem::with('donor')->findOrFail($id);

        return view('items.show', compact('item'));
    }

    /**
     * Verifikasi kelayakan barang donasi oleh Tim Posko Transit (Admin).
     */
    public function verify(Request $request, $id): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
        ]);

        $item = DonationItem::findOrFail($id);

        if ($validated['action'] === 'approve') {
            $item->update(['status' => 'tersedia']);
            $message = 'Barang "' . $item->nama_barang . '" lolos verifikasi dan sekarang tampil di Katalog Publik.';
        } else {
            $item->update(['status' => 'ditolak']);
            $message = 'Barang "' . $item->nama_barang . '" ditolak dan tidak ditampilkan di Katalog Publik.';
        }

        return redirect()
            ->route('items.show', $item->id)
            ->with('success', $message);
    }
}