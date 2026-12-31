@extends('layouts.app')

@section('title', 'Riwayat Permohonan Klaim Saya')

@section('content')
<div class="max-w-6xl mx-auto px-5 sm:px-8 py-10 space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-stone-200 rise">
        <div>
            <p class="flex items-center gap-3 text-[11px] font-semibold uppercase tracking-[.18em] text-ochre mb-2">
                <span class="h-px w-8 bg-ochre"></span>
                Daftar Pengajuan Bantuan
            </p>
            <h1 class="font-display text-3xl sm:text-4xl tracking-tight text-ink">
                Permohonan klaim <em class="text-ochre">saya.</em>
            </h1>
            <p class="text-sm text-warm mt-1.5">
                Pantau nomor permohonan unik dan status verifikasi dari Tim Posko Transit.
            </p>
        </div>

        <a href="{{ route('katalog.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold text-paper bg-forest hover:bg-forest-soft transition-colors self-start sm:self-auto">
            Jelajahi Katalog
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
            </svg>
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

    @if ($claims->isEmpty())
        <div class="bg-white rounded-2xl border border-dashed border-stone-300 p-14 text-center">
            <p class="font-display text-2xl text-ink">Belum ada permohonan klaim.</p>
            <p class="text-xs text-warm mt-2 max-w-sm mx-auto">
                Telusuri katalog barang edukasi tersedia dan tekan tombol Ajukan Klaim pada perlengkapan belajar yang dibutuhkan.
            </p>
            <a href="{{ route('katalog.index') }}" class="mt-5 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-semibold text-paper bg-forest hover:bg-forest-soft transition-colors">
                Buka Katalog Barang
            </a>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-warm">
                    <thead class="bg-paper text-warm uppercase text-[11px] font-semibold tracking-[.12em] border-b border-stone-200">
                        <tr>
                            <th class="px-6 py-4">No. Permohonan</th>
                            <th class="px-6 py-4">Barang Donasi</th>
                            <th class="px-6 py-4">Jumlah</th>
                            <th class="px-6 py-4">Tanggal Ajuan</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($claims as $claim)
                            <tr class="hover:bg-paper/60 transition-colors">
                                <td class="px-6 py-4 font-mono text-xs font-semibold text-ink whitespace-nowrap">
                                    {{ $claim->nomor_permohonan }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-ink">{{ $claim->donationItem->nama_barang ?? 'Barang Dihapus' }}</div>
                                    <div class="text-[11px] text-stone-400">{{ $claim->donationItem->kategori ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-ink whitespace-nowrap">
                                    {{ $claim->jumlah_diklaim }} unit
                                </td>
                                <td class="px-6 py-4 text-xs whitespace-nowrap">
                                    {{ $claim->created_at ? $claim->created_at->format('d M Y, H:i') : '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($claim->isPending())
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-ochre animate-pulse"></span>
                                            {{ $claim->status }}
                                        </span>
                                    @elseif ($claim->isApproved())
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 text-forest border border-forest/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-forest"></span>
                                            {{ $claim->status }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-xs font-semibold bg-red-50 text-red-800 border border-red-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                                            {{ $claim->status }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('claims.show', $claim->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold text-forest bg-cream hover:bg-stone-200/70 transition-colors">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($claims->hasPages())
                <div class="p-4 border-t border-stone-200">
                    {{ $claims->links() }}
                </div>
            @endif
        </div>
    @endif
</div>
@endsection