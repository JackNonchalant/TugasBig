@extends(auth()->check() && auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.app')
@section('page-title', 'Detail Barang Donasi')

@section('title', 'Detail Barang - ' . $item->nama_barang)

@section('content')
<div class="{{ auth()->check() && auth()->user()->isAdmin() ? 'max-w-5xl mx-auto' : 'max-w-5xl mx-auto px-5 sm:px-8 py-10' }}">
    <!-- Breadcrumb & Back Button -->
    <div class="flex items-center justify-between mb-6">
        <nav class="flex items-center gap-2 text-xs text-warm">
            @auth
                @if (auth()->user()->isDonor())
                    <a href="{{ route('donor.dashboard') }}" class="hover:text-forest transition-colors">Dashboard Donatur</a>
                @elseif (auth()->user()->isBeneficiary())
                    <a href="{{ route('beneficiary.dashboard') }}" class="hover:text-forest transition-colors">Katalog Donasi</a>
                @elseif (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-forest transition-colors">Dashboard Admin</a>
                @endif
                <span>/</span>
            @endauth
            <span class="text-ink font-semibold truncate max-w-xs">{{ $item->nama_barang }}</span>
        </nav>

        @auth
            <a href="{{ url()->previous(route('dashboard')) }}" class="group inline-flex items-center gap-1.5 text-xs font-semibold text-warm hover:text-forest transition-colors">
                <svg class="w-4 h-4 transition-transform duration-300 group-hover:-translate-x-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        @endauth
    </div>

    <!-- Main Detail Card -->
    <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden rise">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-0">
            <!-- Left Column: Item Image Gallery (PBI-021) -->
            <div class="bg-cream/70 flex flex-col items-center justify-center p-5 sm:p-8 md:p-10 border-b md:border-b-0 md:border-r border-stone-200 gap-4">
                @if ($item->foto)
                    <div class="w-full max-w-md mx-auto space-y-3">
                        <button
                            type="button"
                            id="open-photo-modal-btn"
                            onclick="openPhotoGalleryModal()"
                            aria-label="Perbesar foto {{ $item->nama_barang }}"
                            class="relative block w-full aspect-[4/3] sm:aspect-square rounded-xl overflow-hidden border border-stone-200 bg-white group cursor-zoom-in focus:outline-none focus:ring-2 focus:ring-forest/40"
                        >
                            <img
                                src="{{ $item->foto_url }}"
                                alt="{{ $item->nama_barang }}"
                                class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                            >
                            <span class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-ink/80 text-paper text-xs font-semibold backdrop-blur-sm shadow-sm group-hover:bg-forest transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zm0-11v6m-3-3h6" />
                                </svg>
                                Perbesar Foto
                            </span>
                        </button>

                        <!-- Responsive Thumbnail Strip -->
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2 overflow-x-auto py-0.5">
                                <button
                                    type="button"
                                    onclick="openPhotoGalleryModal()"
                                    aria-label="Lihat foto fisik barang"
                                    class="w-14 h-14 sm:w-16 sm:h-16 rounded-lg overflow-hidden border-2 border-forest bg-white shrink-0 cursor-pointer focus:outline-none focus:ring-2 focus:ring-forest/40"
                                >
                                    <img
                                        src="{{ $item->foto_url }}"
                                        alt="Thumbnail {{ $item->nama_barang }}"
                                        class="w-full h-full object-cover"
                                    >
                                </button>
                            </div>
                            <button
                                type="button"
                                onclick="openPhotoGalleryModal()"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-forest hover:text-ochre transition-colors cursor-pointer shrink-0"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                                </svg>
                                Buka Galeri
                            </button>
                        </div>
                    </div>
                @else
                    <div class="w-full aspect-[4/3] sm:aspect-square max-w-md rounded-xl bg-paper border border-dashed border-stone-300 flex flex-col items-center justify-center text-stone-400 p-6 text-center">
                        <span class="font-display text-2xl italic text-stone-500 mb-1">{{ $item->kategori }}</span>
                        <span class="text-xs text-warm">Tidak ada foto barang yang diunggah</span>
                    </div>
                @endif
            </div>

            <!-- Right Column: Item Information -->
            <div class="p-6 sm:p-10 flex flex-col justify-between">
                <div>
                    <!-- Badges Row -->
                    <div class="flex flex-wrap items-center gap-2 mb-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold uppercase tracking-[.12em] bg-cream text-ochre border border-stone-200">
                            {{ $item->kategori }}
                        </span>

                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-paper text-warm border border-stone-200">
                            Kondisi: {{ $item->kondisi }}
                        </span>

                        @if ($item->status === 'Menunggu Verifikasi Transit')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-ochre animate-pulse"></span>
                                Menunggu Verifikasi Transit
                            </span>
                        @elseif ($item->status === 'tersedia')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-forest border border-forest/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-forest"></span>
                                Tersedia
                            </span>
                        @elseif ($item->status === 'diproses' || $item->status === 'Dalam Proses Penyaluran')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-sky-50 text-sky-900 border border-sky-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-sky-600 animate-pulse"></span>
                                {{ $item->status === 'diproses' ? 'Sedang Diproses' : $item->status }}
                            </span>
                        @elseif ($item->status === 'ditolak')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-red-50 text-red-800 border border-red-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                                Ditolak
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-stone-100 text-ink border border-stone-200">
                                {{ ucfirst($item->status) }}
                            </span>
                        @endif
                    </div>

                    <!-- Item Name -->
                    <h1 class="font-display text-3xl sm:text-4xl leading-[1.08] tracking-tight text-ink mb-5">
                        {{ $item->nama_barang }}
                    </h1>

                    <!-- Key Details Grid -->
                    <div class="grid grid-cols-2 gap-4 p-4 rounded-xl bg-paper border border-stone-200 mb-6">
                        <div>
                            <div class="text-[11px] text-warm uppercase tracking-wider font-semibold">Jumlah Tersedia</div>
                            <div class="font-display text-2xl {{ (int) $item->jumlah <= 0 ? 'text-red-700' : 'text-forest' }} mt-0.5">
                                {{ $item->jumlah }} <span class="font-sans text-xs font-medium text-warm">Unit / Paket</span>
                            </div>
                            @if ((int) $item->jumlah <= 0)
                                <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-red-50 text-red-700 border border-red-200">
                                    Stok Habis
                                </span>
                            @endif
                        </div>
                        <div>
                            <div class="text-[11px] text-warm uppercase tracking-wider font-semibold">Tanggal Diposting</div>
                            <div class="text-sm font-semibold text-ink mt-1.5">
                                {{ $item->created_at ? $item->created_at->format('d M Y, H:i') : '-' }}
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <h2 class="text-[11px] font-semibold text-warm uppercase tracking-[.14em] mb-2">Deskripsi Barang</h2>
                        <div class="text-sm text-warm leading-relaxed whitespace-pre-line bg-paper rounded-xl border border-stone-200 p-4">
                            {{ $item->deskripsi }}
                        </div>
                    </div>

                    <!-- Informasi Posko Transit & Jadwal Penyerahan -->
                    <div class="mb-6 p-4 rounded-2xl bg-amber-50/70 border border-amber-200">
                        <div class="text-xs font-bold text-amber-900 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Informasi Posko Transit & Jadwal Penyerahan
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <div class="bg-white p-3 rounded-xl border border-amber-100">
                                <span class="text-slate-500 block mb-0.5">Titik Lokasi Posko Transit:</span>
                                <span class="font-bold text-slate-800">{{ $item->lokasi_posko ?? 'Posko Belum Ditentukan' }}</span>
                            </div>
                            <div class="bg-white p-3 rounded-xl border border-amber-100">
                                <span class="text-slate-500 block mb-0.5">Jadwal Tanggal Penyerahan:</span>
                                <span class="font-bold text-slate-800">
                                    {{ $item->jadwal_penyerahan ? \Illuminate\Support\Carbon::parse($item->jadwal_penyerahan)->format('d M Y') : 'Belum Ditentukan' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Donor Information Box -->
                <div class="pt-6 border-t border-stone-200 space-y-4">
                    <div>
                        <div class="text-[11px] font-semibold text-warm uppercase tracking-[.14em] mb-2.5">Informasi Donatur</div>
                        <div class="flex items-center gap-3 p-3.5 rounded-xl bg-paper border border-stone-200">
                            <div class="w-10 h-10 rounded-full bg-forest text-paper flex items-center justify-center font-bold text-sm shrink-0">
                                {{ $item->donor ? strtoupper(substr($item->donor->name, 0, 1)) : 'D' }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-semibold text-ink truncate">{{ $item->donor->name ?? 'Donatur PojokBerbagi' }}</div>
                                <div class="text-xs text-warm truncate">
                                    Terverifikasi sebagai Donatur &bull; {{ $item->donor->email ?? '-' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    @if (auth()->check() && auth()->id() === $item->user_id)
                        <a href="{{ route('items.preview', $item->id) }}"
                           class="group w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-forest text-paper text-sm font-semibold hover:bg-forest-soft transition duration-300 active:scale-95">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            Pratinjau Data
                        </a>
                    @endif

                    @if (auth()->check() && auth()->user()->isBeneficiary())
                        @php
                            $isOutOfStock = (int) $item->jumlah <= 0;
                            $isClaimable = !$isOutOfStock && $item->status === 'tersedia';
                        @endphp

                        @if ($isClaimable)
                            <form action="{{ route('items.claim', $item->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        id="btn-ajukan-klaim"
                                        class="group w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-forest text-paper text-sm font-semibold hover:bg-forest-soft transition duration-300 active:scale-95 cursor-pointer">
                                    Ajukan Klaim
                                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                                    </svg>
                                </button>
                            </form>
                        @else
                            <div class="space-y-1.5">
                                <button type="button"
                                        id="btn-ajukan-klaim"
                                        disabled
                                        aria-disabled="true"
                                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-stone-200 text-stone-500 text-sm font-semibold cursor-not-allowed">
                                    Ajukan Klaim
                                </button>
                                <p class="text-xs text-red-700 text-center">
                                    @if ($isOutOfStock)
                                        Stok barang saat ini habis (0 unit). Tombol ajukan klaim dinonaktifkan.
                                    @else
                                        Barang saat ini tidak berstatus tersedia untuk diklaim.
                                    @endif
                                </p>
                            </div>
                        @endif
                    @endif

                    @if (auth()->check() && auth()->user()->isAdmin() && $item->status === 'tersedia')
                        <a href="{{ route('admin.distributions.create', ['item_id' => $item->id]) }}"
                           class="group w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-forest text-paper text-sm font-semibold hover:bg-forest-soft transition duration-300 active:scale-95">
                            Salurkan Barang Ini
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if ($item->foto)
<!-- Responsive Photo Gallery Lightbox Modal (PBI-021) -->
<div
    id="photo-gallery-modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="photo-modal-title"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/85 backdrop-blur-sm p-3 sm:p-6 md:p-10"
    onclick="if (event.target === this) closePhotoGalleryModal()"
>
    <div class="relative w-full max-w-4xl bg-paper rounded-2xl border border-stone-200 overflow-hidden shadow-2xl flex flex-col max-h-[92vh]">
        <!-- Modal Header -->
        <div class="flex items-center justify-between gap-3 px-4 sm:px-6 py-3.5 bg-white border-b border-stone-200">
            <div class="min-w-0">
                <h2 id="photo-modal-title" class="text-sm sm:text-base font-bold text-ink truncate">
                    {{ $item->nama_barang }}
                </h2>
                <p class="text-[11px] sm:text-xs text-warm truncate">
                    Galeri Foto Fisik &bull; Kondisi: {{ $item->kondisi }}
                </p>
            </div>
            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                <button
                    type="button"
                    onclick="adjustPhotoZoom(-0.25)"
                    aria-label="Perkecil foto"
                    class="p-2 rounded-lg bg-paper border border-stone-200 text-ink hover:bg-cream transition-colors cursor-pointer"
                    title="Perkecil"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zm-3-8h6" />
                    </svg>
                </button>
                <span id="photo-zoom-label" class="text-xs font-semibold text-warm min-w-[3rem] text-center">100%</span>
                <button
                    type="button"
                    onclick="adjustPhotoZoom(0.25)"
                    aria-label="Perbesar foto"
                    class="p-2 rounded-lg bg-paper border border-stone-200 text-ink hover:bg-cream transition-colors cursor-pointer"
                    title="Perbesar"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zm0-11v6m-3-3h6" />
                    </svg>
                </button>
                <button
                    type="button"
                    id="close-photo-modal-btn"
                    onclick="closePhotoGalleryModal()"
                    aria-label="Tutup galeri foto"
                    class="p-2 rounded-lg bg-stone-100 text-ink hover:bg-red-50 hover:text-red-700 transition-colors cursor-pointer"
                    title="Tutup (Esc)"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Modal Responsive Image Canvas -->
        <div class="flex-1 overflow-auto bg-stone-950/95 flex items-center justify-center p-3 sm:p-6 min-h-[260px]">
            <img
                id="photo-modal-image"
                src="{{ $item->foto_url }}"
                alt="Foto diperbesar {{ $item->nama_barang }}"
                class="max-w-full max-h-[68vh] sm:max-h-[72vh] w-auto h-auto object-contain rounded-lg transition-transform duration-200 ease-out select-none"
                style="transform: scale(1);"
            >
        </div>

        <!-- Modal Footer -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 px-4 sm:px-6 py-3 bg-white border-t border-stone-200 text-xs text-warm">
            <span>Gunakan tombol + / - untuk memperbesar detail fisik barang.</span>
            <div class="flex items-center gap-3">
                <button type="button" onclick="resetPhotoZoom()" class="font-semibold text-warm hover:text-ink transition-colors cursor-pointer">
                    Reset Zoom
                </button>
                <a href="{{ $item->foto_url }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-forest hover:text-ochre transition-colors">
                    Buka Gambar Asli &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    let currentPhotoZoom = 1;

    function openPhotoGalleryModal() {
        const modal = document.getElementById('photo-gallery-modal');
        if (!modal) return;
        resetPhotoZoom();
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closePhotoGalleryModal() {
        const modal = document.getElementById('photo-gallery-modal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    function adjustPhotoZoom(delta) {
        currentPhotoZoom = Math.min(2.5, Math.max(0.75, currentPhotoZoom + delta));
        applyPhotoZoom();
    }

    function resetPhotoZoom() {
        currentPhotoZoom = 1;
        applyPhotoZoom();
    }

    function applyPhotoZoom() {
        const img = document.getElementById('photo-modal-image');
        const label = document.getElementById('photo-zoom-label');
        if (img) img.style.transform = 'scale(' + currentPhotoZoom + ')';
        if (label) label.textContent = Math.round(currentPhotoZoom * 100) + '%';
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closePhotoGalleryModal();
        }
    });
</script>
@endif
@endsection
