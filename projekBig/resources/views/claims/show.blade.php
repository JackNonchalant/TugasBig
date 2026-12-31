@extends('layouts.app')

@section('title', 'Detail Permohonan ' . $claim->nomor_permohonan)

@section('content')
<div class="max-w-4xl mx-auto px-5 sm:px-8 py-10 space-y-6">
    <!-- Breadcrumb -->
    <div class="flex items-center justify-between gap-4">
        <nav class="flex items-center gap-2 text-xs text-warm">
            <a href="{{ route('claims.index') }}" class="hover:text-forest transition-colors">Permohonan Klaim Saya</a>
            <span>/</span>
            <span class="font-mono font-semibold text-ink">{{ $claim->nomor_permohonan }}</span>
        </nav>

        <a href="{{ route('claims.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-warm hover:text-forest transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar
        </a>
    </div>

    @if (session('success'))
        <div class="flex items-center gap-3 p-4 rounded-xl bg-white border border-forest/25 text-forest text-sm">
            <span class="w-2 h-2 rounded-full bg-forest shrink-0"></span>
            <p class="font-medium">{{ session('success') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div class="flex items-center gap-3 p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 text-sm">
            <span class="w-2 h-2 rounded-full bg-red-600 shrink-0"></span>
            <p class="font-medium">{{ session('error') }}</p>
        </div>
    @endif

    <!-- Card Utama -->
    <div class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8 space-y-6 rise">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-6 border-b border-stone-200">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[.16em] text-warm mb-1">Nomor Permohonan Unik</p>
                <h1 class="font-mono text-2xl sm:text-3xl font-bold text-ink tracking-tight">{{ $claim->nomor_permohonan }}</h1>
                <p class="text-xs text-warm mt-1.5">
                    Diajukan pada {{ $claim->created_at ? $claim->created_at->format('d M Y, H:i') : '-' }}
                </p>
            </div>

            <div>
                @if ($claim->isPending())
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                        <span class="w-2 h-2 rounded-full bg-ochre animate-pulse"></span>
                        {{ $claim->status }}
                    </span>
                @elseif ($claim->isApproved())
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-emerald-50 text-forest border border-forest/20">
                        <span class="w-2 h-2 rounded-full bg-forest"></span>
                        {{ $claim->status }}
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-red-50 text-red-800 border border-red-200">
                        <span class="w-2 h-2 rounded-full bg-red-600"></span>
                        {{ $claim->status }}
                    </span>
                @endif
            </div>
        </div>

        <!-- Ringkasan Barang -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-4 rounded-xl bg-paper border border-stone-200 text-xs">
            <div class="sm:col-span-2">
                <span class="text-warm uppercase tracking-wider font-semibold text-[10px]">Barang yang Diklaim</span>
                <div class="font-display text-2xl text-ink mt-1">
                    @if ($claim->donationItem)
                        <a href="{{ route('items.show', $claim->donationItem->id) }}" class="hover:text-forest transition-colors">
                            {{ $claim->donationItem->nama_barang }}
                        </a>
                    @else
                        Barang Donasi
                    @endif
                </div>
                <div class="text-warm mt-1">
                    {{ $claim->donationItem->kategori ?? '-' }} &bull; {{ $claim->donationItem->lokasi_posko ?? 'Posko Transit Pusat' }}
                </div>
            </div>
            <div class="sm:border-l sm:border-stone-200 sm:pl-4 flex flex-col justify-center">
                <span class="text-warm uppercase tracking-wider font-semibold text-[10px]">Kuota Diklaim</span>
                <div class="font-display text-3xl text-forest leading-tight mt-0.5">{{ $claim->jumlah_diklaim }} <span class="font-sans text-xs font-medium text-warm">unit</span></div>
                @if ($claim->isPending())
                    <span class="text-[11px] text-amber-700 mt-0.5">Sedang dikunci sementara</span>
                @endif
            </div>
        </div>

        <!-- Catatan Keterangan Kebutuhan -->
        <div>
            <h2 class="text-[11px] font-semibold uppercase tracking-[.14em] text-warm mb-2">Catatan Keterangan Kebutuhan</h2>
            <div class="p-4 rounded-xl bg-paper border border-stone-200 text-sm text-ink leading-relaxed whitespace-pre-line">
                {{ $claim->catatan_kebutuhan ?: 'Tidak ada catatan tambahan yang dicantumkan.' }}
            </div>
        </div>

        <!-- Berkas Bukti Kebutuhan -->
        <div>
            <h2 class="text-[11px] font-semibold uppercase tracking-[.14em] text-warm mb-2">Dokumen Bukti Kebutuhan</h2>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 rounded-xl bg-paper border border-stone-200">
                <div class="min-w-0">
                    <div class="text-sm font-semibold text-ink truncate">{{ $claim->dokumen_nama_asli ?: 'Dokumen Bukti' }}</div>
                    <div class="text-xs text-warm">Berkas privat &bull; hanya dapat diakses Anda dan Tim Posko Transit</div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('claims.document', $claim->id) }}" target="_blank" rel="noopener" class="px-3.5 py-2 rounded-lg text-xs font-semibold text-forest bg-cream hover:bg-stone-200/70 transition-colors">
                        Lihat Berkas
                    </a>
                    <a href="{{ route('claims.document', ['claim' => $claim->id, 'download' => 1]) }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold text-paper bg-forest hover:bg-forest-soft transition-colors">
                        Unduh
                    </a>
                </div>
            </div>
        </div>

        <!-- Hasil Verifikasi (jika sudah diproses) -->
        @if (!$claim->isPending())
            <div class="p-4 rounded-xl border {{ $claim->isApproved() ? 'bg-emerald-50/70 border-forest/20' : 'bg-red-50/70 border-red-200' }}">
                <div class="text-[11px] font-semibold uppercase tracking-[.14em] {{ $claim->isApproved() ? 'text-forest' : 'text-red-800' }} mb-1">
                    Hasil Verifikasi Tim Posko Transit
                </div>
                <p class="text-xs text-warm mb-2">
                    Diverifikasi oleh <strong class="text-ink">{{ $claim->verifier->name ?? 'Tim Posko Transit' }}</strong>
                    pada {{ $claim->verified_at ? $claim->verified_at->format('d M Y, H:i') : '-' }}
                </p>
                @if ($claim->catatan_verifikasi)
                    <p class="text-sm text-ink whitespace-pre-line">{{ $claim->catatan_verifikasi }}</p>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection