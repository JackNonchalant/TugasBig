{{-- resources/views/admin/claims/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Verifikasi Permohonan Klaim')
@section('page-title', 'Verifikasi Klaim')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-stone-200 rise">
        <div>
            <p class="flex items-center gap-3 text-[11px] font-semibold uppercase tracking-[.18em] text-ochre mb-2">
                <span class="h-px w-8 bg-ochre"></span>
                Tim Posko Transit — Panel Verifikasi
            </p>
            <h1 class="font-display text-3xl sm:text-4xl tracking-tight text-ink">
                Permohonan klaim <em class="text-ochre">penerima manfaat.</em>
            </h1>
            <p class="text-sm text-warm mt-1.5">
                Periksa bukti kebutuhan, baca catatan urgensi, lalu setujui atau tolak permohonan klaim barang.
            </p>
        </div>

        <span class="text-xs font-semibold text-warm bg-white border border-stone-200 px-3.5 py-2 rounded-xl self-start sm:self-auto">
            <strong class="text-ochre">{{ $statusCounts['menunggu'] }}</strong> menunggu verifikasi
        </span>
    </div>

    <!-- Filter Tab Status & Pencarian -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            @php
                $tabs = [
                    ['label' => 'Semua', 'value' => '', 'count' => $statusCounts['semua']],
                    ['label' => 'Menunggu Verifikasi', 'value' => \App\Models\ItemClaim::STATUS_MENUNGGU, 'count' => $statusCounts['menunggu']],
                    ['label' => 'Disetujui', 'value' => \App\Models\ItemClaim::STATUS_DISETUJUI, 'count' => $statusCounts['disetujui']],
                    ['label' => 'Ditolak', 'value' => \App\Models\ItemClaim::STATUS_DITOLAK, 'count' => $statusCounts['ditolak']],
                ];
            @endphp

            @foreach ($tabs as $tab)
                @php $isActive = $activeStatus === $tab['value']; @endphp
                <a href="{{ route('admin.claims.index', array_filter(['status' => $tab['value'], 'q' => $search])) }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold border transition-colors
                          {{ $isActive ? 'bg-forest text-paper border-forest' : 'bg-white text-warm border-stone-200 hover:border-stone-300 hover:text-ink' }}">
                    <span>{{ $tab['label'] }}</span>
                    <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $isActive ? 'bg-paper/20 text-paper' : 'bg-paper text-ink' }}">
                        {{ $tab['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.claims.index') }}" class="flex items-center gap-2 w-full lg:w-80">
            @if ($activeStatus !== '')
                <input type="hidden" name="status" value="{{ $activeStatus }}">
            @endif
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Cari no. permohonan, barang, penerima..."
                class="flex-1 min-w-0 px-3.5 py-2 rounded-xl bg-white border border-stone-200 text-xs text-ink placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-forest/20 focus:border-forest"
            >
            <button type="submit" class="px-4 py-2 rounded-xl text-xs font-semibold text-paper bg-forest hover:bg-forest-soft transition-colors cursor-pointer shrink-0">
                Cari
            </button>
        </form>
    </div>

    <!-- Tabel Daftar Permohonan Klaim -->
    <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden reveal">
        @if ($claims->isEmpty())
            <div class="p-14 text-center">
                <p class="font-display text-2xl text-ink">Tidak ada permohonan klaim ditemukan.</p>
                <p class="text-xs text-warm mt-2">
                    @if ($search !== '' || $activeStatus !== '')
                        Coba ubah filter status atau kata kunci pencarian.
                    @else
                        Belum ada pengajuan klaim masuk dari Penerima Manfaat.
                    @endif
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-warm">
                    <thead class="bg-paper text-warm uppercase text-[11px] font-semibold tracking-[.12em] border-b border-stone-200">
                        <tr>
                            <th class="px-6 py-4">No. Permohonan</th>
                            <th class="px-6 py-4">Barang & Kuota</th>
                            <th class="px-6 py-4">Penerima Manfaat</th>
                            <th class="px-6 py-4">Catatan Kebutuhan</th>
                            <th class="px-6 py-4">Bukti</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($claims as $claim)
                            <tr class="hover:bg-paper/60 transition-colors align-top">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-mono text-xs font-semibold text-ink">{{ $claim->nomor_permohonan }}</div>
                                    <div class="text-[11px] text-stone-400 mt-0.5">
                                        {{ $claim->created_at ? $claim->created_at->format('d M Y, H:i') : '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-ink">{{ $claim->donationItem->nama_barang ?? 'Barang Dihapus' }}</div>
                                    <div class="text-[11px] text-warm mt-0.5">
                                        {{ $claim->jumlah_diklaim }} unit &bull; {{ $claim->donationItem->kategori ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-xs font-semibold text-ink">{{ $claim->beneficiary->name ?? '-' }}</div>
                                    <div class="text-[11px] text-stone-400">{{ $claim->beneficiary->email ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 max-w-xs">
                                    @if ($claim->catatan_kebutuhan)
                                        <p class="text-xs text-ink leading-relaxed">
                                            {{ \Illuminate\Support\Str::limit($claim->catatan_kebutuhan, 90) }}
                                        </p>
                                    @else
                                        <span class="text-xs italic text-stone-400">Tidak ada catatan</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="{{ route('claims.document', $claim->id) }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-semibold text-forest bg-cream hover:bg-stone-200/70 transition-colors">
                                        Lihat
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($claim->isPending())
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-ochre animate-pulse"></span>
                                            Menunggu Verifikasi
                                        </span>
                                    @elseif ($claim->isApproved())
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 text-forest border border-forest/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-forest"></span>
                                            Disetujui
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-xs font-semibold bg-red-50 text-red-800 border border-red-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                                            Ditolak
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.claims.show', $claim->id) }}"
                                       class="group inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold text-paper bg-forest hover:bg-forest-soft transition-colors">
                                        {{ $claim->isPending() ? 'Periksa' : 'Detail' }}
                                        <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                        </svg>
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
        @endif
    </div>
</div>
@endsection