{{-- resources/views/admin/claims/show.blade.php --}}
@extends('layouts.admin')

@section('title', 'Periksa Klaim ' . $claim->nomor_permohonan)
@section('page-title', 'Detail Verifikasi Klaim')

@section('content')
@php
    $ext = strtolower(pathinfo($claim->dokumen_nama_asli ?: $claim->dokumen_bukti, PATHINFO_EXTENSION));
    $isImageProof = in_array($ext, ['jpg', 'jpeg'], true);
@endphp

<div class="max-w-6xl mx-auto space-y-6">
    <!-- Breadcrumb -->
    <div class="flex items-center justify-between gap-4">
        <nav class="flex items-center gap-2 text-xs text-warm">
            <a href="{{ route('admin.claims.index') }}" class="hover:text-forest transition-colors">Verifikasi Klaim</a>
            <span>/</span>
            <span class="font-mono font-semibold text-ink">{{ $claim->nomor_permohonan }}</span>
        </nav>

        <a href="{{ route('admin.claims.index') }}" class="group inline-flex items-center gap-1.5 text-xs font-semibold text-warm hover:text-forest transition-colors">
            <svg class="w-4 h-4 transition-transform duration-300 group-hover:-translate-x-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar
        </a>
    </div>

    <!-- Header Ringkasan -->
    <div class="bg-white rounded-2xl border border-stone-200 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 rise">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[.16em] text-warm mb-1">Nomor Permohonan Unik</p>
            <h1 class="font-mono text-2xl sm:text-3xl font-bold text-ink tracking-tight">{{ $claim->nomor_permohonan }}</h1>
            <p class="text-xs text-warm mt-1">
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <!-- Kolom Kiri: Data Barang, Penerima, Catatan Urgensi, dan Bukti -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Barang yang Diklaim -->
            <section class="bg-white rounded-2xl border border-stone-200 p-6 space-y-4 rise">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-[11px] font-semibold uppercase tracking-[.16em] text-ochre">Barang Donasi yang Diklaim</h2>
                    @if ($claim->donationItem)
                        <a href="{{ route('items.show', $claim->donationItem->id) }}" class="text-xs font-semibold text-forest hover:text-ochre transition-colors">
                            Lihat Detail Barang →
                        </a>
                    @endif
                </div>

                @if ($claim->donationItem)
                    <div class="flex flex-col sm:flex-row gap-4">
                        <div class="w-full sm:w-28 h-28 rounded-xl bg-cream border border-stone-200 overflow-hidden shrink-0">
                            @if ($claim->donationItem->foto_url)
                                <img src="{{ $claim->donationItem->foto_url }}" alt="{{ $claim->donationItem->nama_barang }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-[11px] text-stone-400 p-2 text-center">
                                    Tanpa Foto
                                </div>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0 space-y-3">
                            <div>
                                <div class="font-display text-2xl text-ink leading-tight">{{ $claim->donationItem->nama_barang }}</div>
                                <div class="text-xs text-warm mt-0.5">
                                    {{ $claim->donationItem->kategori }} &bull; Kondisi: {{ $claim->donationItem->kondisi }} &bull; {{ $claim->donationItem->lokasi_posko ?? 'Posko Transit Pusat' }}
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-2 text-xs">
                                <div class="p-2.5 rounded-xl bg-paper border border-stone-200">
                                    <span class="text-warm block text-[10px] uppercase tracking-wider font-semibold">Diklaim</span>
                                    <span class="font-semibold text-forest text-sm">{{ $claim->jumlah_diklaim }} unit</span>
                                </div>
                                <div class="p-2.5 rounded-xl bg-paper border border-stone-200">
                                    <span class="text-warm block text-[10px] uppercase tracking-wider font-semibold">Total Dikunci</span>
                                    <span class="font-semibold text-amber-800 text-sm">{{ $claim->donationItem->jumlah_dikunci }} unit</span>
                                </div>
                                <div class="p-2.5 rounded-xl bg-paper border border-stone-200">
                                    <span class="text-warm block text-[10px] uppercase tracking-wider font-semibold">Sisa Kuota</span>
                                    <span class="font-semibold text-ink text-sm">{{ $claim->donationItem->sisa_kuota }} / {{ $claim->donationItem->jumlah }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <p class="text-sm text-warm">Data barang donasi sudah tidak tersedia.</p>
                @endif
            </section>

            <!-- Catatan Keterangan Kebutuhan (PBI-024) -->
            <section class="bg-white rounded-2xl border border-stone-200 p-6 space-y-3 rise">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-[11px] font-semibold uppercase tracking-[.16em] text-ochre">Catatan Keterangan Kebutuhan</h2>
                    @if ($claim->catatan_kebutuhan)
                        <span class="text-[11px] text-warm tabular-nums">
                            {{ mb_strlen($claim->catatan_kebutuhan) }} / 500 karakter
                        </span>
                    @endif
                </div>

                <div class="p-4 rounded-xl bg-amber-50/50 border border-amber-200 text-sm text-ink leading-relaxed whitespace-pre-line break-words">
                    {{ $claim->catatan_kebutuhan ?: 'Penerima manfaat tidak mencantumkan catatan keterangan tambahan.' }}
                </div>
            </section>

            <!-- Berkas Bukti Kebutuhan (PBI-023) -->
            <section class="bg-white rounded-2xl border border-stone-200 p-6 space-y-4 rise">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-[11px] font-semibold uppercase tracking-[.16em] text-ochre">Dokumen Bukti Kebutuhan</h2>
                        <p class="text-xs text-warm mt-0.5 truncate">{{ $claim->dokumen_nama_asli ?: 'Dokumen Bukti' }} (Format: {{ strtoupper($ext ?: '-') }})</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('claims.document', $claim->id) }}" target="_blank" rel="noopener"
                           class="px-3.5 py-2 rounded-lg text-xs font-semibold text-forest bg-cream hover:bg-stone-200/70 transition-colors">
                            Buka di Tab Baru
                        </a>
                        <a href="{{ route('claims.document', ['claim' => $claim->id, 'download' => 1]) }}"
                           class="px-3.5 py-2 rounded-lg text-xs font-semibold text-paper bg-forest hover:bg-forest-soft transition-colors">
                            Unduh Berkas
                        </a>
                    </div>
                </div>

                @if ($isImageProof)
                    <div class="rounded-xl overflow-hidden border border-stone-200 bg-paper p-2">
                        <img src="{{ route('claims.document', $claim->id) }}"
                             alt="Bukti kebutuhan {{ $claim->nomor_permohonan }}"
                             class="w-full max-h-[420px] object-contain mx-auto rounded-lg">
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-stone-300 bg-paper p-6 text-center text-xs text-warm">
                        Berkas berformat PDF. Gunakan tombol <strong class="text-ink">Buka di Tab Baru</strong> untuk meninjau dokumen langsung di browser atau <strong class="text-ink">Unduh Berkas</strong>.
                    </div>
                @endif
            </section>
        </div>

        <!-- Kolom Kanan: Info Penerima & Panel Keputusan Verifikasi -->
        <div class="space-y-6">
            <!-- Info Penerima Manfaat -->
            <section class="bg-white rounded-2xl border border-stone-200 p-6 space-y-4 rise">
                <h2 class="text-[11px] font-semibold uppercase tracking-[.16em] text-ochre">Identitas Penerima Manfaat</h2>

                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-forest text-paper flex items-center justify-center text-sm font-bold shrink-0">
                        {{ $claim->beneficiary ? strtoupper(substr($claim->beneficiary->name, 0, 1)) : 'P' }}
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-semibold text-ink truncate">{{ $claim->beneficiary->name ?? '-' }}</div>
                        <div class="text-xs text-warm truncate">{{ $claim->beneficiary->email ?? '-' }}</div>
                    </div>
                </div>

                @if (!empty($claim->beneficiary?->no_telepon) || !empty($claim->beneficiary?->alamat))
                    <div class="pt-3 border-t border-stone-200/80 space-y-2 text-xs">
                        @if (!empty($claim->beneficiary?->no_telepon))
                            <div>
                                <span class="text-warm block">No. Telepon</span>
                                <span class="font-semibold text-ink">{{ $claim->beneficiary->no_telepon }}</span>
                            </div>
                        @endif
                        @if (!empty($claim->beneficiary?->alamat))
                            <div>
                                <span class="text-warm block">Alamat</span>
                                <span class="font-medium text-ink">{{ $claim->beneficiary->alamat }}</span>
                            </div>
                        @endif
                    </div>
                @endif
            </section>

            <!-- Panel Tindakan Verifikasi -->
            <section class="bg-white rounded-2xl border border-stone-200 p-6 space-y-4 rise">
                <h2 class="text-[11px] font-semibold uppercase tracking-[.16em] text-ochre">Keputusan Tim Posko Transit</h2>

                @if ($claim->isPending())
                    <form method="POST" action="{{ route('admin.claims.verify', $claim->id) }}" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <label for="catatan_verifikasi" class="text-xs font-semibold text-ink">
                                    Catatan Verifikasi (Opsional)
                                </label>
                                <span id="verify-char-counter" class="text-[11px] text-warm tabular-nums">0 / 500</span>
                            </div>
                            <textarea
                                id="catatan_verifikasi"
                                name="catatan_verifikasi"
                                rows="4"
                                maxlength="500"
                                placeholder="Tuliskan alasan penolakan atau catatan persetujuan untuk penerima manfaat..."
                                class="w-full px-3.5 py-2.5 rounded-xl bg-paper border border-stone-300 text-xs text-ink placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-forest/20 focus:border-forest resize-y"
                            >{{ old('catatan_verifikasi') }}</textarea>
                            @error('catatan_verifikasi')
                                <p class="mt-1 text-xs text-red-700 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2.5 pt-1">
                            <button
                                type="submit"
                                name="action"
                                value="approve"
                                onclick="return confirm('Setujui permohonan klaim {{ $claim->nomor_permohonan }}? Kuota barang akan tetap dikunci untuk proses penyaluran.')"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl text-xs font-semibold text-paper bg-forest hover:bg-forest-soft transition-colors cursor-pointer"
                            >
                                Setujui Permohonan
                            </button>

                            <button
                                type="submit"
                                name="action"
                                value="reject"
                                onclick="return confirm('Tolak permohonan klaim {{ $claim->nomor_permohonan }} dan kembalikan kuota ({{ $claim->jumlah_diklaim }} unit) ke katalog?')"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold text-red-700 bg-red-50 hover:bg-red-100 border border-red-200 transition-colors cursor-pointer"
                            >
                                Tolak & Kembalikan Kuota
                            </button>
                        </div>
                    </form>
                @else
                    <div class="p-4 rounded-xl border {{ $claim->isApproved() ? 'bg-emerald-50/70 border-forest/20' : 'bg-red-50/70 border-red-200' }} space-y-2">
                        <div class="text-xs font-semibold {{ $claim->isApproved() ? 'text-forest' : 'text-red-800' }}">
                            Status: {{ $claim->status }}
                        </div>
                        <div class="text-xs text-warm">
                            Oleh: <strong class="text-ink">{{ $claim->verifier->name ?? 'Tim Posko Transit' }}</strong><br>
                            Waktu: {{ $claim->verified_at ? $claim->verified_at->format('d M Y, H:i') : '-' }}
                        </div>
                        @if ($claim->catatan_verifikasi)
                            <div class="pt-2 border-t border-stone-200/70 text-xs text-ink whitespace-pre-line">
                                {{ $claim->catatan_verifikasi }}
                            </div>
                        @endif
                    </div>

                    @if ($claim->isApproved() && $claim->donationItem)
                        <a href="{{ route('admin.distributions.create', ['item_id' => $claim->donationItem->id]) }}"
                           class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold text-paper bg-forest hover:bg-forest-soft transition-colors">
                            Lanjutkan ke Penyaluran →
                        </a>
                    @endif
                @endif
            </section>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const textarea = document.getElementById('catatan_verifikasi');
        const counter = document.getElementById('verify-char-counter');
        if (!textarea || !counter) return;

        function update() {
            counter.textContent = `${textarea.value.length} / 500`;
        }

        textarea.addEventListener('input', update);
        update();
    })();
</script>
@endpush