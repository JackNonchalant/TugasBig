@extends('layouts.app')

@section('title', 'Pratinjau Data - ' . $item->nama_barang)

@section('content')
<div class="max-w-6xl mx-auto px-5 sm:px-8 py-10 space-y-6">
    <!-- Top Bar: Breadcrumb & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <nav class="flex items-center gap-2 text-xs text-warm flex-wrap">
            <a href="{{ route('donor.dashboard') }}" class="hover:text-forest transition-colors">Dashboard Donatur</a>
            <span>/</span>
            <a href="{{ route('items.show', $item->id) }}" class="hover:text-forest transition-colors truncate max-w-[200px]">{{ $item->nama_barang }}</a>
            <span>/</span>
            <span class="text-ink font-semibold">Pratinjau Data</span>
        </nav>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('items.show', $item->id) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-stone-200 text-xs font-semibold text-ink hover:bg-paper transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Detail Barang
            </a>
        </div>
    </div>

    <!-- Owner Preview Banner -->
    <div class="rounded-2xl bg-forest text-paper p-6 sm:p-8 border border-forest-soft rise">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="flex items-center gap-2.5 text-[11px] font-semibold uppercase tracking-[.18em] text-[#f0a974] mb-2">
                    <span class="w-2 h-2 rounded-full bg-[#f0a974]"></span>
                    Mode Pratinjau Pemilik Postingan
                </p>
                <h1 class="font-display text-3xl sm:text-4xl leading-tight tracking-tight">
                    Pratinjau Data <em class="text-[#f0a974]">Barang Donasi</em>
                </h1>
                <p class="text-paper/75 text-xs sm:text-sm mt-2 max-w-2xl leading-relaxed">
                    Periksa kembali seluruh informasi postingan barang donasi Anda di bawah ini untuk memastikan nama, deskripsi, kondisi, foto, dan status postingan telah terisi dengan benar.
                </p>
            </div>
            <div class="shrink-0">
                <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/10 border border-white/15 text-xs font-semibold text-paper">
                    ID Postingan: #DON-{{ str_pad((string) $item->id, 4, '0', STR_PAD_LEFT) }}
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left & Center: Structured Data Verification Table -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-200 overflow-hidden">
            <div class="p-6 border-b border-stone-200 flex items-center justify-between gap-3">
                <div>
                    <h2 class="font-display text-2xl text-ink">Rincian Data Tersimpan</h2>
                    <p class="text-xs text-warm mt-0.5">Ringkasan seluruh kolom informasi barang donasi yang tercatat di sistem</p>
                </div>
                @if ($item->status === 'Menunggu Verifikasi Transit')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-ochre animate-pulse"></span>
                        Menunggu Verifikasi Transit
                    </span>
                @elseif ($item->status === 'tersedia')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-forest border border-forest/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-forest"></span>
                        Tersedia
                    </span>
                @elseif ($item->status === 'diproses' || $item->status === 'Dalam Proses Penyaluran')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-semibold bg-sky-50 text-sky-900 border border-sky-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-600"></span>
                        {{ $item->status === 'diproses' ? 'Sedang Diproses' : $item->status }}
                    </span>
                @elseif ($item->status === 'ditolak')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-semibold bg-red-50 text-red-800 border border-red-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                        Ditolak
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-md text-xs font-semibold bg-stone-100 text-ink border border-stone-200">
                        {{ ucfirst($item->status) }}
                    </span>
                @endif
            </div>

            <dl class="divide-y divide-stone-200/80 text-sm">
                <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-warm">Nama Barang</dt>
                    <dd class="sm:col-span-2 font-semibold text-ink">{{ $item->nama_barang }}</dd>
                </div>

                <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-warm">Kategori</dt>
                    <dd class="sm:col-span-2 text-ink">{{ $item->kategori }}</dd>
                </div>

                <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-warm">Kondisi Barang</dt>
                    <dd class="sm:col-span-2">
                        <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-semibold bg-paper border border-stone-200 text-ink">
                            {{ $item->kondisi }}
                        </span>
                    </dd>
                </div>

                <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-warm">Jumlah</dt>
                    <dd class="sm:col-span-2 font-semibold text-forest">{{ $item->jumlah }} Unit / Paket</dd>
                </div>

                <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-warm">Status Postingan</dt>
                    <dd class="sm:col-span-2 font-semibold text-ink">{{ $item->status }}</dd>
                </div>

                <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-warm">Deskripsi</dt>
                    <dd class="sm:col-span-2 text-warm leading-relaxed whitespace-pre-line">{{ $item->deskripsi }}</dd>
                </div>

                <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-warm">Lokasi Posko Transit</dt>
                    <dd class="sm:col-span-2 text-ink">{{ $item->lokasi_posko ?? 'Posko Belum Ditentukan' }}</dd>
                </div>

                <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-warm">Jadwal Penyerahan</dt>
                    <dd class="sm:col-span-2 text-ink">
                        {{ $item->jadwal_penyerahan ? \Illuminate\Support\Carbon::parse($item->jadwal_penyerahan)->format('d M Y') : 'Belum Ditentukan' }}
                    </dd>
                </div>

                <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-warm">Foto Barang</dt>
                    <dd class="sm:col-span-2">
                        @if ($item->foto)
                            <div class="flex items-center gap-3">
                                <img src="{{ $item->foto_url }}" alt="{{ $item->nama_barang }}"
                                     class="w-20 h-20 rounded-xl object-cover border border-stone-200">
                                <div class="text-xs text-warm">
                                    <div class="font-semibold text-forest">Foto terunggah</div>
                                    <a href="{{ $item->foto_url }}" target="_blank" rel="noopener noreferrer" class="underline hover:text-ink">
                                        Lihat ukuran penuh
                                    </a>
                                </div>
                            </div>
                        @else
                            <span class="text-xs text-warm italic">Tidak ada foto yang diunggah</span>
                        @endif
                    </dd>
                </div>

                <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-warm">Tanggal Diposting</dt>
                    <dd class="sm:col-span-2 text-ink">
                        {{ $item->created_at ? $item->created_at->format('d M Y, H:i') : '-' }}
                    </dd>
                </div>
            </dl>
        </div>

        <!-- Right Column: Catalog Card Preview -->
        <div class="space-y-4">
            <div class="bg-cream/80 rounded-2xl border border-stone-200 p-5">
                <p class="text-[11px] font-semibold uppercase tracking-[.16em] text-ochre mb-1">Simulasi Tampilan</p>
                <h3 class="font-display text-xl text-ink mb-4">Pratinjau Kartu Katalog</h3>

                <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-sm">
                    <div class="aspect-[4/3] bg-paper flex items-center justify-center overflow-hidden border-b border-stone-200">
                        @if ($item->foto)
                            <img src="{{ $item->foto_url }}" alt="{{ $item->nama_barang }}" class="w-full h-full object-cover">
                        @else
                            <div class="text-center p-4 text-stone-400">
                                <span class="font-display text-lg italic text-stone-500 block">{{ $item->kategori }}</span>
                                <span class="text-[11px] text-warm">Belum ada foto</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-4 space-y-2.5">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold uppercase tracking-wider bg-cream text-ochre border border-stone-200">
                                {{ $item->kategori }}
                            </span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-paper text-warm border border-stone-200">
                                {{ $item->kondisi }}
                            </span>
                        </div>

                        <h4 class="font-display text-xl text-ink leading-snug">
                            {{ $item->nama_barang }}
                        </h4>

                        <p class="text-xs text-warm line-clamp-3 leading-relaxed">
                            {{ $item->deskripsi }}
                        </p>

                        <div class="pt-3 border-t border-stone-200/80 flex items-center justify-between text-xs">
                            <span class="font-semibold text-forest">{{ $item->jumlah }} Unit</span>
                            <span class="text-warm">{{ $item->donor->name ?? auth()->user()->name }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <a href="{{ route('donor.dashboard') }}"
               class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-white border border-stone-200 text-xs font-semibold text-ink hover:bg-paper transition-colors">
                Kembali ke Dashboard Donatur
            </a>
        </div>
    </div>
</div>
@endsection
