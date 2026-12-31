@extends('layouts.app')

@section('title', 'Pertanyaan Umum (FAQ), Lokasi Posko & Kontak Bantuan')

@section('content')
<div class="max-w-6xl mx-auto px-5 sm:px-8 py-10 sm:py-14">

    {{-- ═══════════════════ HEADER HALAMAN & NAVIGASI BAGIAN F-11 ═══════════════════ --}}
    <div class="max-w-3xl mb-8 sm:mb-10 rise">
        <p class="flex items-center gap-3 text-[11px] font-semibold uppercase tracking-[.18em] text-ochre mb-2.5">
            <span class="h-px w-8 bg-ochre"></span>
            Pusat Informasi, Posko Transit &amp; Bantuan
        </p>
        <h1 class="font-display text-4xl sm:text-[2.95rem] leading-[1.05] tracking-tight text-ink">
            Pertanyaan umum seputar <em class="text-ochre">donasi barang.</em>
        </h1>
        <p class="text-sm sm:text-base text-warm mt-3 leading-relaxed">
            Pelajari tata cara mendonasikan barang layak pakai, temukan alamat serta peta lokasi Posko Transit terdekat untuk serah terima bantuan, atau kirimkan pesan kepada tim pengelola.
        </p>

        {{-- Navigasi Cepat Antar-Bagian Modul F-11 --}}
        <nav aria-label="Navigasi bagian halaman bantuan" class="mt-6 flex flex-wrap items-center gap-2">
            <a href="#daftar-faq"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold bg-white border border-stone-200 text-ink hover:border-forest hover:text-forest transition-colors">
                Pertanyaan Umum (FAQ)
            </a>
            <a href="#lokasi-posko"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold bg-white border border-stone-200 text-ink hover:border-forest hover:text-forest transition-colors">
                <svg class="w-3.5 h-3.5 text-ochre" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Lokasi &amp; Peta Posko Transit
            </a>
            <a href="#form-kontak"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold bg-white border border-stone-200 text-ink hover:border-forest hover:text-forest transition-colors">
                Formulir Kontak Bantuan
            </a>
        </nav>
    </div>

    {{-- ═══════════════════ BAGIAN 1: PENCARIAN & ACCORDION FAQ (PBI-031) ═══════════════════ --}}
    <div id="daftar-faq" class="scroll-mt-24">
        <section aria-label="Pencarian FAQ" class="bg-white rounded-2xl border border-stone-200 p-5 sm:p-6 mb-6 rise" style="--d: 80ms">
            <label for="faq-search" class="block text-[11px] font-semibold text-warm uppercase tracking-[.14em] mb-2">
                Cari Topik Pertanyaan
            </label>

            <div class="relative flex items-center">
                <svg class="w-5 h-5 text-warm absolute left-4 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.2-5.2m1.7-4.3a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z" />
                </svg>

                <input
                    type="text"
                    id="faq-search"
                    value="{{ $initialQuery }}"
                    autocomplete="off"
                    placeholder="Ketik kata kunci, misal: layak pakai, posko transit, verifikasi, biaya..."
                    aria-controls="faq-accordion-list"
                    class="block w-full pl-12 pr-24 py-3 bg-paper border border-stone-200 rounded-xl text-sm text-ink placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-forest/20 focus:border-forest transition-all"
                >

                <button
                    type="button"
                    id="faq-clear-btn"
                    aria-label="Hapus kata kunci pencarian"
                    class="{{ $initialQuery === '' ? 'hidden' : 'inline-flex' }} absolute right-2.5 items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold text-warm bg-cream hover:text-ink hover:bg-stone-200/80 transition-colors cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Hapus
                </button>
            </div>

            <div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Filter kategori FAQ">
                    <button
                        type="button"
                        data-faq-cat="all"
                        class="faq-cat-pill px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors cursor-pointer bg-forest text-paper border-forest"
                    >
                        Semua Topik
                    </button>
                    @foreach ($kategoriList as $kat)
                        <button
                            type="button"
                            data-faq-cat="{{ $kat }}"
                            class="faq-cat-pill px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors cursor-pointer bg-paper text-warm border-stone-200 hover:border-forest/40 hover:text-ink"
                        >
                            {{ $kat }}
                        </button>
                    @endforeach
                </div>

                <p id="faq-result-count" aria-live="polite" class="text-xs text-warm shrink-0">
                    Menampilkan <strong id="faq-visible-num" class="text-ink">{{ count($faqs) }}</strong> dari <strong class="text-ink">{{ count($faqs) }}</strong> pertanyaan
                </p>
            </div>
        </section>

        <section aria-label="Daftar Pertanyaan Umum" class="rise" style="--d: 140ms">
            <div id="faq-accordion-list" class="space-y-3">
                @foreach ($faqs as $index => $faq)
                    @php
                        $isFirst = $index === 0;
                        $triggerId = 'faq-trigger-' . $faq['id'];
                        $panelId = 'faq-panel-' . $faq['id'];
                    @endphp
                    <article
                        class="faq-item bg-white rounded-2xl border border-stone-200 transition-colors duration-200 data-[open=true]:border-forest/40"
                        data-open="{{ $isFirst ? 'true' : 'false' }}"
                        data-category="{{ $faq['kategori'] }}"
                        data-search="{{ mb_strtolower($faq['pertanyaan'] . ' ' . $faq['jawaban'] . ' ' . $faq['kategori']) }}"
                    >
                        <h2 class="m-0">
                            <button
                                type="button"
                                id="{{ $triggerId }}"
                                aria-expanded="{{ $isFirst ? 'true' : 'false' }}"
                                aria-controls="{{ $panelId }}"
                                class="faq-trigger w-full text-left px-5 sm:px-6 py-4 sm:py-5 flex items-start justify-between gap-4 rounded-2xl focus:outline-none focus-visible:ring-2 focus-visible:ring-forest/30 cursor-pointer group"
                            >
                                <div class="space-y-1 min-w-0">
                                    <span class="inline-block text-[10px] font-semibold uppercase tracking-[.15em] text-ochre">
                                        {{ $faq['kategori'] }}
                                    </span>
                                    <span class="block text-sm sm:text-base font-semibold text-ink group-hover:text-forest transition-colors leading-snug">
                                        {{ $faq['pertanyaan'] }}
                                    </span>
                                </div>

                                <span
                                    class="faq-icon mt-1 w-8 h-8 rounded-xl bg-cream border border-stone-200 text-forest flex items-center justify-center shrink-0 transition-transform duration-300 {{ $isFirst ? 'rotate-180 bg-forest text-paper border-forest' : '' }}"
                                    aria-hidden="true"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </span>
                            </button>
                        </h2>

                        <div
                            id="{{ $panelId }}"
                            role="region"
                            aria-labelledby="{{ $triggerId }}"
                            class="faq-panel grid transition-[grid-template-rows,opacity] duration-300 ease-out {{ $isFirst ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0' }}"
                        >
                            <div class="overflow-hidden">
                                <div class="px-5 sm:px-6 pb-5 pt-1 border-t border-stone-100 text-sm text-warm leading-relaxed">
                                    {{ $faq['jawaban'] }}
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div
                id="faq-empty-state"
                class="hidden bg-white rounded-2xl border border-stone-200 p-10 sm:p-12 text-center"
            >
                <div class="w-12 h-12 rounded-2xl bg-cream border border-stone-200 text-ochre flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.2-5.2m1.7-4.3a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z" />
                    </svg>
                </div>
                <h3 class="font-display text-2xl text-ink">Topik pertanyaan tidak ditemukan</h3>
                <p class="text-sm text-warm mt-1.5 max-w-md mx-auto leading-relaxed">
                    Tidak ada pertanyaan atau jawaban yang cocok dengan kata kunci <strong id="faq-empty-keyword" class="text-ink"></strong>. Coba gunakan kata yang lebih umum atau hubungi tim kami di bawah.
                </p>
                <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
                    <button
                        type="button"
                        id="faq-reset-btn"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-semibold text-paper bg-forest hover:bg-forest-soft transition cursor-pointer"
                    >
                        Reset Pencarian
                    </button>
                    <a
                        href="#form-kontak"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-semibold text-ink bg-cream border border-stone-200 hover:border-forest/40 transition"
                    >
                        Kirim Pesan Bantuan
                    </a>
                </div>
            </div>
        </section>
    </div>

    {{-- ═══════════════════ BAGIAN 2: DAFTAR ALAMAT & PETA INTERAKTIF POSKO TRANSIT (PBI-033) ═══════════════════ --}}
    <section id="lokasi-posko" aria-label="Daftar Alamat dan Peta Lokasi Posko Transit" class="scroll-mt-24 mt-16 pt-12 border-t border-stone-200 space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div class="max-w-2xl">
                <p class="flex items-center gap-2.5 text-[11px] font-semibold uppercase tracking-[.16em] text-ochre mb-2">
                    <span class="h-px w-6 bg-ochre"></span>
                    Titik Serah Terima Bantuan
                </p>
                <h2 class="font-display text-3xl sm:text-[2.3rem] leading-tight text-ink">
                    Daftar alamat &amp; peta <em class="text-ochre">Posko Transit.</em>
                </h2>
                <p class="text-sm text-warm mt-1.5 leading-relaxed">
                    Klik salah satu kartu posko untuk memfokuskan titiknya di peta, atau gunakan lokasi perangkat Anda untuk mengurutkan posko transit terdekat.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <button
                    type="button"
                    id="posko-locate-btn"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold text-paper bg-forest hover:bg-forest-soft transition cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 2v2m0 16v2m10-10h-2M4 12H2m15.07-5.07l-1.41 1.41M8.34 15.66l-1.41 1.41m0-10.14l1.41 1.41m8.73 8.73l-1.41-1.41M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span id="posko-locate-label">Urutkan dari Lokasi Saya</span>
                </button>

                <button
                    type="button"
                    id="posko-fit-btn"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs font-semibold text-ink bg-white border border-stone-200 hover:border-forest/50 transition cursor-pointer"
                >
                    Tampilkan Semua Titik
                </button>
            </div>
        </div>

        {{-- Bar Pencarian Wilayah / Nama Posko & Status Geolocation --}}
        <div class="bg-white rounded-2xl border border-stone-200 p-4 sm:p-5 space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                <div class="relative flex-1 flex items-center">
                    <svg class="w-4 h-4 text-warm absolute left-3.5 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.2-5.2m1.7-4.3a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z" />
                    </svg>
                    <label for="posko-search" class="sr-only">Cari nama atau wilayah posko transit</label>
                    <input
                        type="text"
                        id="posko-search"
                        autocomplete="off"
                        placeholder="Filter nama posko, wilayah/kecamatan, atau alamat..."
                        class="block w-full pl-10 pr-20 py-2.5 bg-paper border border-stone-200 rounded-xl text-xs sm:text-sm text-ink placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-forest/20 focus:border-forest transition-all"
                    >
                    <button
                        type="button"
                        id="posko-clear-btn"
                        class="hidden absolute right-2 px-2.5 py-1 rounded-lg text-[11px] font-semibold text-warm bg-cream hover:text-ink cursor-pointer"
                    >
                        Hapus
                    </button>
                </div>

                <p class="text-xs text-warm shrink-0">
                    Menampilkan <strong id="posko-visible-count" class="text-ink">{{ $transitPosts->count() }}</strong> dari <strong class="text-ink">{{ $transitPosts->count() }}</strong> posko aktif
                </p>
            </div>

            <div id="posko-geo-status" aria-live="polite" class="hidden text-xs px-3.5 py-2.5 rounded-xl border"></div>
        </div>

        {{-- Split-View Responsif: Daftar Kartu Posko (Kiri) + Peta Interaktif Leaflet (Kanan) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            {{-- Daftar Kartu Posko Transit --}}
            <div class="lg:col-span-5 space-y-3">
                <div id="posko-card-list" class="space-y-3 lg:max-h-[540px] lg:overflow-y-auto lg:pr-1">
                    @foreach ($transitPosts as $idx => $post)
                        <article
                            id="posko-card-{{ $post->id }}"
                            data-posko-id="{{ $post->id }}"
                            data-lat="{{ $post->latitude }}"
                            data-lng="{{ $post->longitude }}"
                            data-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                            data-search="{{ mb_strtolower($post->name . ' ' . $post->city_or_area . ' ' . $post->address . ' ' . $post->officer_name) }}"
                            tabindex="0"
                            role="button"
                            aria-label="Fokuskan peta ke {{ $post->name }}"
                            class="posko-card bg-white rounded-2xl border p-5 transition-all cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-forest/30 {{ $idx === 0 ? 'border-forest ring-2 ring-forest/15 bg-cream/35' : 'border-stone-200 hover:border-forest/50' }}"
                        >
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <span class="inline-block px-2.5 py-0.5 rounded-md text-[10px] font-semibold uppercase tracking-wider bg-cream text-ochre border border-stone-200">
                                    {{ $post->city_or_area }}
                                </span>
                                <span class="posko-distance-badge hidden px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-forest border border-forest/20 shrink-0"></span>
                            </div>

                            <h3 class="text-base font-bold text-ink leading-snug">
                                {{ $post->name }}
                            </h3>

                            {{-- Alamat Lengkap --}}
                            <p class="text-xs text-warm mt-1.5 leading-relaxed flex items-start gap-2">
                                <svg class="w-4 h-4 text-ochre shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>{{ $post->address }}</span>
                            </p>

                            {{-- Jam Operasional & Kontak Petugas --}}
                            <div class="mt-3 pt-3 border-t border-stone-100 space-y-1.5 text-xs">
                                <div class="flex items-center gap-2 text-forest font-medium">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>{{ $post->operating_hours }}</span>
                                </div>
                                <div class="flex items-center gap-2 text-warm">
                                    <svg class="w-3.5 h-3.5 text-warm shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span>Petugas: <strong class="text-ink">{{ $post->officer_name }}</strong> ({{ $post->officer_phone }})</span>
                                </div>
                            </div>

                            {{-- Tombol Aksi Langsung: WhatsApp, Telepon, Rute Google Maps --}}
                            <div class="mt-3.5 pt-3 border-t border-stone-100 flex flex-wrap items-center gap-2">
                                <a
                                    href="{{ $post->whatsapp_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    onclick="event.stopPropagation()"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[11px] font-semibold bg-forest text-paper hover:bg-forest-soft transition-colors"
                                >
                                    WhatsApp Petugas
                                </a>
                                <a
                                    href="{{ $post->tel_url }}"
                                    onclick="event.stopPropagation()"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[11px] font-semibold bg-paper text-ink border border-stone-200 hover:border-forest/50 transition-colors"
                                >
                                    Telepon
                                </a>
                                <a
                                    href="{{ $post->google_maps_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    onclick="event.stopPropagation()"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-[11px] font-semibold text-ochre bg-cream border border-stone-200 hover:border-ochre/50 transition-colors ml-auto"
                                >
                                    Rute Maps &nearr;
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div id="posko-empty-state" class="hidden bg-white rounded-2xl border border-stone-200 p-8 text-center">
                    <p class="font-display text-xl text-ink">Posko tidak ditemukan</p>
                    <p class="text-xs text-warm mt-1">Tidak ada posko transit yang cocok dengan filter pencarian tersebut.</p>
                    <button type="button" id="posko-reset-filter-btn" class="mt-4 px-4 py-2 rounded-xl text-xs font-semibold bg-forest text-paper cursor-pointer">
                        Tampilkan Semua Posko
                    </button>
                </div>
            </div>

            {{-- Container Peta Interaktif Leaflet + OpenStreetMap --}}
            <div class="lg:col-span-7 bg-white rounded-2xl border border-stone-200 p-3 sm:p-4 lg:sticky lg:top-20">
                <div
                    id="posko-map"
                    role="region"
                    aria-label="Peta interaktif lokasi Posko Transit PojokBerbagi"
                    class="posko-leaflet-map w-full h-[420px] sm:h-[510px] rounded-xl overflow-hidden border border-stone-200"
                ></div>
                <div class="mt-2.5 px-1 flex flex-wrap items-center justify-between gap-2 text-[11px] text-warm">
                    <span>Klik pin pada peta atau kartu di samping untuk melihat detail posko &amp; navigasi rute.</span>
                    <span>Peta &copy; Kontributor OpenStreetMap</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════ BAGIAN 3: FORMULIR KONTAK BANTUAN (F-11 • PBI-032) ═══════════════════ --}}
    <section id="kontak-kami" class="mt-16 pt-12 border-t border-stone-200">
        <div id="form-kontak" class="scroll-mt-24 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            {{-- Kolom Kiri (7 kolom): Formulir Kontak Bantuan --}}
            <div class="lg:col-span-7 bg-white rounded-2xl border border-stone-200 p-6 sm:p-8">
                <div class="mb-6">
                    <p class="flex items-center gap-2.5 text-[11px] font-semibold uppercase tracking-[.16em] text-ochre mb-2">
                        <span class="h-px w-6 bg-ochre"></span>
                        Formulir Kontak Bantuan
                    </p>
                    <h2 class="font-display text-3xl sm:text-[2.15rem] leading-tight text-ink">
                        Masih butuh bantuan? <em class="text-ochre">Kirimkan pesan.</em>
                    </h2>
                    <p class="text-sm text-warm mt-1.5 leading-relaxed">
                        Sampaikan kendala transaksi, pengambilan barang, atau pertanyaan Anda. Kami akan mengirimkan bukti penerimaan ke email Anda.
                    </p>
                </div>

                @if (session('contact_submitted'))
                    @php $submitted = session('contact_submitted'); @endphp
                    <div role="status" class="mb-6 p-4 rounded-xl bg-emerald-50/80 border border-forest/25 text-forest text-xs space-y-1">
                        <div class="font-semibold text-sm flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-forest shrink-0"></span>
                            <span>Pesan Terkirim — Nomor Referensi {{ $submitted['reference_code'] }}</span>
                        </div>
                        @if (!empty($submitted['mail_sent']))
                            <p class="text-warm leading-relaxed pl-4">
                                Email konfirmasi penerimaan telah dikirimkan ke <strong class="text-ink">{{ $submitted['email'] }}</strong>. Tim pengelola kami akan segera menindaklanjuti pesan Anda.
                            </p>
                        @else
                            <p class="text-warm leading-relaxed pl-4">
                                Pesan Anda sudah aman tersimpan di database kami. Pengiriman email konfirmasi otomatis ke <strong class="text-ink">{{ $submitted['email'] }}</strong> sedang mengalami kendala jaringan, namun tim kami tetap akan segera membantu Anda.
                            </p>
                        @endif
                    </div>
                @endif

                <form id="contact-support-form" method="POST" action="{{ route('contact.store') }}" class="space-y-5" novalidate>
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="contact-name" class="block text-[11px] font-semibold text-warm uppercase tracking-[.14em] mb-2">
                                Nama Lengkap <span class="text-ochre">*</span>
                            </label>
                            <input
                                type="text"
                                name="name"
                                id="contact-name"
                                value="{{ old('name', auth()->user()?->name ?? '') }}"
                                required
                                maxlength="120"
                                placeholder="Nama lengkap Anda"
                                class="block w-full px-4 py-2.5 bg-paper border @error('name') border-red-400 ring-1 ring-red-300 @else border-stone-200 @enderror rounded-xl text-sm text-ink placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-forest/20 focus:border-forest transition-all"
                            >
                            @error('name')
                                <p class="text-xs text-red-700 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contact-email" class="block text-[11px] font-semibold text-warm uppercase tracking-[.14em] mb-2">
                                Alamat Email <span class="text-ochre">*</span>
                            </label>
                            <input
                                type="email"
                                name="email"
                                id="contact-email"
                                value="{{ old('email', auth()->user()?->email ?? '') }}"
                                required
                                maxlength="150"
                                placeholder="nama@email.com"
                                class="block w-full px-4 py-2.5 bg-paper border @error('email') border-red-400 ring-1 ring-red-300 @else border-stone-200 @enderror rounded-xl text-sm text-ink placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-forest/20 focus:border-forest transition-all"
                            >
                            @error('email')
                                <p class="text-xs text-red-700 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    @auth
                        <p class="text-[11px] text-warm -mt-2">
                            Terisi otomatis dari akun <strong class="text-ink">{{ auth()->user()->email }}</strong> (tetap dapat Anda ubah bila perlu).
                        </p>
                    @endauth

                    <div>
                        <label for="contact-subject" class="block text-[11px] font-semibold text-warm uppercase tracking-[.14em] mb-2">
                            Subjek <span class="text-ochre">*</span>
                        </label>
                        <input
                            type="text"
                            name="subject"
                            id="contact-subject"
                            value="{{ old('subject') }}"
                            required
                            maxlength="200"
                            placeholder="Contoh: Kendala pengambilan barang atau Pertanyaan status transaksi"
                            class="block w-full px-4 py-2.5 bg-paper border @error('subject') border-red-400 ring-1 ring-red-300 @else border-stone-200 @enderror rounded-xl text-sm text-ink placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-forest/20 focus:border-forest transition-all"
                        >
                        @error('subject')
                            <p class="text-xs text-red-700 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="contact-message" class="block text-[11px] font-semibold text-warm uppercase tracking-[.14em]">
                                Pesan Kendala <span class="text-ochre">*</span>
                            </label>
                            <span id="contact-char-counter" class="text-[11px] text-warm">0 / 2000</span>
                        </div>
                        <textarea
                            name="message"
                            id="contact-message"
                            rows="4"
                            required
                            maxlength="2000"
                            placeholder="Jelaskan kendala transaksi, nama barang donasi, atau pertanyaan Anda secara rinci agar tim pengelola dapat segera membantu..."
                            class="block w-full px-4 py-2.5 bg-paper border @error('message') border-red-400 ring-1 ring-red-300 @else border-stone-200 @enderror rounded-xl text-sm text-ink placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-forest/20 focus:border-forest transition-all"
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-xs text-red-700 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <span class="text-[11px] text-warm">
                            Konfirmasi penerimaan akan dikirim otomatis ke email Anda.
                        </span>
                        <button
                            type="submit"
                            id="contact-submit-btn"
                            class="group inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold text-paper bg-forest hover:bg-forest-soft transition duration-300 active:scale-95 disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer shrink-0"
                        >
                            <span id="contact-submit-label">Kirim Pesan Bantuan</span>
                            <svg id="contact-submit-arrow" class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                            <svg id="contact-submit-spinner" class="hidden w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Kolom Kanan (5 kolom): Saluran Kontak Langsung & Jam Layanan --}}
            <aside class="lg:col-span-5 bg-cream/85 rounded-2xl border border-stone-200 p-6 sm:p-7 space-y-5">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[.16em] text-ochre">Saluran Langsung</p>
                    <h3 class="font-display text-2xl text-ink mt-1">Hubungi Tim Pengelola</h3>
                    <p class="text-xs text-warm mt-1.5 leading-relaxed">
                        Selain melalui formulir di samping, Anda juga dapat menghubungi layanan bantuan pusat PojokBerbagi pada jam operasional berikut.
                    </p>
                </div>

                <div class="p-3.5 rounded-xl bg-paper border border-stone-200 text-xs text-warm">
                    <span class="block text-[10px] font-semibold uppercase tracking-wider text-ochre mb-0.5">Jam Layanan Operasional</span>
                    <strong class="text-ink">{{ $kontak['jam_layanan'] ?? 'Senin – Jumat, 08.00 – 17.00 WIB' }}</strong>
                </div>

                <div class="space-y-3">
                    <a
                        href="mailto:{{ $kontak['email'] ?? 'halo@pojokberbagi.id' }}"
                        class="flex items-center gap-3.5 p-4 rounded-xl bg-white border border-stone-200 hover:border-forest/50 transition-colors group"
                    >
                        <span class="w-10 h-10 rounded-xl bg-paper border border-stone-200 text-forest flex items-center justify-center shrink-0 group-hover:bg-forest group-hover:text-paper transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <span class="block text-[11px] font-semibold uppercase tracking-wider text-warm">Email Layanan</span>
                            <span class="block text-sm font-semibold text-ink truncate">{{ $kontak['email'] ?? 'halo@pojokberbagi.id' }}</span>
                        </div>
                    </a>

                    <a
                        href="{{ $kontak['whatsapp_link'] ?? '#' }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex items-center gap-3.5 p-4 rounded-xl bg-white border border-stone-200 hover:border-forest/50 transition-colors group"
                    >
                        <span class="w-10 h-10 rounded-xl bg-paper border border-stone-200 text-forest flex items-center justify-center shrink-0 group-hover:bg-forest group-hover:text-paper transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <span class="block text-[11px] font-semibold uppercase tracking-wider text-warm">WhatsApp Admin Posko</span>
                            <span class="block text-sm font-semibold text-ink">{{ $kontak['whatsapp'] ?? '0812-3400-1100' }}</span>
                        </div>
                    </a>
                </div>
            </aside>
        </div>
    </section>

</div>

{{-- Data JSON Posko Transit untuk Leaflet Map --}}
<script id="posko-transit-data" type="application/json">@json($transitPostsJson)</script>
@endsection

@push('scripts')
<script>
    (function () {
        // ═══════════════════ 1. ACCORDION & PENCARIAN FAQ (PBI-031) ═══════════════════
        var searchInput = document.getElementById('faq-search');
        var clearBtn = document.getElementById('faq-clear-btn');
        var resetBtn = document.getElementById('faq-reset-btn');
        var emptyState = document.getElementById('faq-empty-state');
        var emptyKeyword = document.getElementById('faq-empty-keyword');
        var visibleNum = document.getElementById('faq-visible-num');
        var accordionList = document.getElementById('faq-accordion-list');
        var items = Array.prototype.slice.call(document.querySelectorAll('.faq-item'));
        var catPills = Array.prototype.slice.call(document.querySelectorAll('.faq-cat-pill'));
        var activeCategory = 'all';

        function setItemOpen(item, open) {
            var trigger = item.querySelector('.faq-trigger');
            var panel = item.querySelector('.faq-panel');
            var icon = item.querySelector('.faq-icon');

            item.setAttribute('data-open', open ? 'true' : 'false');
            trigger.setAttribute('aria-expanded', open ? 'true' : 'false');

            if (open) {
                panel.classList.remove('grid-rows-[0fr]', 'opacity-0');
                panel.classList.add('grid-rows-[1fr]', 'opacity-100');
                icon.classList.add('rotate-180', 'bg-forest', 'text-paper', 'border-forest');
                icon.classList.remove('bg-cream', 'text-forest', 'border-stone-200');
            } else {
                panel.classList.remove('grid-rows-[1fr]', 'opacity-100');
                panel.classList.add('grid-rows-[0fr]', 'opacity-0');
                icon.classList.remove('rotate-180', 'bg-forest', 'text-paper', 'border-forest');
                icon.classList.add('bg-cream', 'text-forest', 'border-stone-200');
            }
        }

        items.forEach(function (item) {
            var trigger = item.querySelector('.faq-trigger');
            trigger.addEventListener('click', function () {
                var isOpen = trigger.getAttribute('aria-expanded') === 'true';
                setItemOpen(item, !isOpen);
            });
        });

        function applyFilters() {
            var query = (searchInput.value || '').trim().toLowerCase();
            var matchedCount = 0;

            if (query.length > 0) {
                clearBtn.classList.remove('hidden');
                clearBtn.classList.add('inline-flex');
            } else {
                clearBtn.classList.add('hidden');
                clearBtn.classList.remove('inline-flex');
            }

            items.forEach(function (item) {
                var haystack = (item.getAttribute('data-search') || '').toLowerCase();
                var category = item.getAttribute('data-category') || '';
                var matchesQuery = query === '' || haystack.indexOf(query) !== -1;
                var matchesCat = activeCategory === 'all' || category === activeCategory;

                if (matchesQuery && matchesCat) {
                    item.classList.remove('hidden');
                    matchedCount++;
                    if (query !== '') {
                        setItemOpen(item, true);
                    }
                } else {
                    item.classList.add('hidden');
                }
            });

            if (visibleNum) {
                visibleNum.textContent = String(matchedCount);
            }

            if (matchedCount === 0) {
                accordionList.classList.add('hidden');
                emptyState.classList.remove('hidden');
                if (emptyKeyword) {
                    emptyKeyword.textContent = query !== '' ? '"' + searchInput.value.trim() + '"' : 'kategori tersebut';
                }
            } else {
                accordionList.classList.remove('hidden');
                emptyState.classList.add('hidden');
            }
        }

        catPills.forEach(function (pill) {
            pill.addEventListener('click', function () {
                activeCategory = pill.getAttribute('data-faq-cat') || 'all';
                catPills.forEach(function (p) {
                    var selected = (p.getAttribute('data-faq-cat') || 'all') === activeCategory;
                    p.className = selected
                        ? 'faq-cat-pill px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors cursor-pointer bg-forest text-paper border-forest'
                        : 'faq-cat-pill px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors cursor-pointer bg-paper text-warm border-stone-200 hover:border-forest/40 hover:text-ink';
                });
                applyFilters();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }

        function resetAll() {
            searchInput.value = '';
            activeCategory = 'all';
            catPills.forEach(function (p, idx) {
                p.className = idx === 0
                    ? 'faq-cat-pill px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors cursor-pointer bg-forest text-paper border-forest'
                    : 'faq-cat-pill px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors cursor-pointer bg-paper text-warm border-stone-200 hover:border-forest/40 hover:text-ink';
            });
            items.forEach(function (item, idx) {
                setItemOpen(item, idx === 0);
            });
            applyFilters();
            searchInput.focus();
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                searchInput.value = '';
                applyFilters();
                searchInput.focus();
            });
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', resetAll);
        }

        if (searchInput && searchInput.value.trim() !== '') {
            applyFilters();
        }

        // ═══════════════════ 2. PETA INTERAKTIF & DAFTAR POSKO TRANSIT (PBI-033) ═══════════════════
        var poskoDataEl = document.getElementById('posko-transit-data');
        var poskoList = [];
        try {
            poskoList = poskoDataEl ? JSON.parse(poskoDataEl.textContent || '[]') : [];
        } catch (e) {
            poskoList = [];
        }

        var poskoCardListEl = document.getElementById('posko-card-list');
        var poskoCards = Array.prototype.slice.call(document.querySelectorAll('.posko-card'));
        var poskoSearch = document.getElementById('posko-search');
        var poskoClearBtn = document.getElementById('posko-clear-btn');
        var poskoResetBtn = document.getElementById('posko-reset-filter-btn');
        var poskoEmptyEl = document.getElementById('posko-empty-state');
        var poskoVisibleCountEl = document.getElementById('posko-visible-count');
        var poskoLocateBtn = document.getElementById('posko-locate-btn');
        var poskoLocateLabel = document.getElementById('posko-locate-label');
        var poskoFitBtn = document.getElementById('posko-fit-btn');
        var poskoGeoStatus = document.getElementById('posko-geo-status');

        var leafletMap = null;
        var markersById = {};
        var userLocationMarker = null;
        var selectedPoskoId = poskoList.length > 0 ? poskoList[0].id : null;

        function escapeHtml(str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function createPinIcon(L, isActive) {
            var bg = isActive ? '#D97736' : '#14362B';
            var size = isActive ? 38 : 32;
            var svg = '<svg xmlns="http://www.w3.org/2000/svg" width="' + size + '" height="' + size + '" viewBox="0 0 36 36">'
                + '<path d="M18 2C11.37 2 6 7.37 6 14c0 8.85 10.55 19.04 11.01 19.47a1.45 1.45 0 0 0 1.98 0C19.45 33.04 30 22.85 30 14c0-6.63-5.37-12-12-12z" fill="' + bg + '" stroke="#FAF9F6" stroke-width="2.2"/>'
                + '<circle cx="18" cy="14" r="4.5" fill="#FAF9F6"/>'
                + '</svg>';

            return L.divIcon({
                className: 'posko-marker-icon',
                html: svg,
                iconSize: [size, size],
                iconAnchor: [size / 2, size - 2],
                popupAnchor: [0, -(size - 6)],
            });
        }

        function buildPopupHtml(post) {
            return '<div style="min-width:220px; max-width:260px;">'
                + '<div style="font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:#D97736; margin-bottom:2px;">' + escapeHtml(post.city_or_area) + '</div>'
                + '<div style="font-size:14px; font-weight:700; color:#1C1917; margin-bottom:4px;">' + escapeHtml(post.name) + '</div>'
                + '<div style="font-size:12px; color:#57534E; margin-bottom:6px;">' + escapeHtml(post.address) + '</div>'
                + '<div style="font-size:11.5px; color:#14362B; font-weight:600; margin-bottom:3px;">Jam: ' + escapeHtml(post.operating_hours) + '</div>'
                + '<div style="font-size:11.5px; color:#57534E; margin-bottom:10px;">Petugas: <strong style="color:#1C1917;">' + escapeHtml(post.officer_name) + '</strong> (' + escapeHtml(post.officer_phone) + ')</div>'
                + '<div style="display:flex; gap:6px;">'
                + '<a href="' + escapeHtml(post.whatsapp_url) + '" target="_blank" rel="noopener noreferrer" style="flex:1; text-align:center; padding:6px 8px; border-radius:8px; background:#14362B; color:#FAF9F6; font-size:11px; font-weight:600; text-decoration:none;">WhatsApp</a>'
                + '<a href="' + escapeHtml(post.google_maps_url) + '" target="_blank" rel="noopener noreferrer" style="flex:1; text-align:center; padding:6px 8px; border-radius:8px; background:#F3EFE6; color:#D97736; border:1px solid #E7E5E4; font-size:11px; font-weight:600; text-decoration:none;">Rute Maps &nearr;</a>'
                + '</div>'
                + '</div>';
        }

        function highlightCard(poskoId, scrollCardIntoView) {
            selectedPoskoId = Number(poskoId);

            poskoCards.forEach(function (card) {
                var id = Number(card.getAttribute('data-posko-id'));
                var isSelected = id === selectedPoskoId;
                card.setAttribute('data-selected', isSelected ? 'true' : 'false');

                if (isSelected) {
                    card.classList.add('border-forest', 'ring-2', 'ring-forest/15', 'bg-cream/35');
                    card.classList.remove('border-stone-200');
                    if (scrollCardIntoView && typeof card.scrollIntoView === 'function') {
                        card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
                } else {
                    card.classList.remove('border-forest', 'ring-2', 'ring-forest/15', 'bg-cream/35');
                    card.classList.add('border-stone-200');
                }
            });

            if (window.L && leafletMap) {
                Object.keys(markersById).forEach(function (k) {
                    var mId = Number(k);
                    markersById[k].setIcon(createPinIcon(window.L, mId === selectedPoskoId));
                });
            }
        }

        function selectPosko(poskoId, flyMapToMarker) {
            var id = Number(poskoId);
            highlightCard(id, !flyMapToMarker);

            var marker = markersById[id];
            if (leafletMap && marker) {
                if (flyMapToMarker) {
                    leafletMap.flyTo(marker.getLatLng(), 14, { duration: 0.7 });
                }
                marker.openPopup();
            }
        }

        poskoCards.forEach(function (card) {
            var id = Number(card.getAttribute('data-posko-id'));
            card.addEventListener('click', function () {
                selectPosko(id, true);
            });
            card.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    selectPosko(id, true);
                }
            });
        });

        function fitAllVisibleMarkers() {
            if (!leafletMap || !window.L) return;
            var coords = [];
            poskoCards.forEach(function (card) {
                if (!card.classList.contains('hidden')) {
                    var lat = parseFloat(card.getAttribute('data-lat'));
                    var lng = parseFloat(card.getAttribute('data-lng'));
                    if (!isNaN(lat) && !isNaN(lng)) {
                        coords.push([lat, lng]);
                    }
                }
            });
            if (userLocationMarker) {
                var uLatLng = userLocationMarker.getLatLng();
                coords.push([uLatLng.lat, uLatLng.lng]);
            }
            if (coords.length === 1) {
                leafletMap.flyTo(coords[0], 14, { duration: 0.6 });
            } else if (coords.length > 1) {
                leafletMap.fitBounds(window.L.latLngBounds(coords), { padding: [36, 36] });
            }
        }

        function initPoskoMap() {
            var mapContainer = document.getElementById('posko-map');
            if (!mapContainer || !window.L || leafletMap || poskoList.length === 0) return;

            var L = window.L;
            var first = poskoList[0];
            leafletMap = L.map(mapContainer, {
                scrollWheelZoom: false,
            }).setView([first.latitude, first.longitude], 12);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap',
            }).addTo(leafletMap);

            poskoList.forEach(function (post, index) {
                var marker = L.marker([post.latitude, post.longitude], {
                    icon: createPinIcon(L, index === 0),
                    title: post.name,
                }).addTo(leafletMap);

                marker.bindPopup(buildPopupHtml(post));
                marker.on('click', function () {
                    highlightCard(post.id, true);
                });

                markersById[post.id] = marker;
            });

            fitAllVisibleMarkers();
        }

        if (window.L) {
            initPoskoMap();
        } else {
            window.addEventListener('leaflet:ready', initPoskoMap);
            window.addEventListener('load', initPoskoMap);
        }

        if (poskoFitBtn) {
            poskoFitBtn.addEventListener('click', fitAllVisibleMarkers);
        }

        // Filter Nama / Wilayah Posko Transit
        function filterPoskoCards() {
            var q = (poskoSearch ? poskoSearch.value : '').trim().toLowerCase();
            var visibleCount = 0;

            if (poskoClearBtn) {
                if (q.length > 0) {
                    poskoClearBtn.classList.remove('hidden');
                } else {
                    poskoClearBtn.classList.add('hidden');
                }
            }

            poskoCards.forEach(function (card) {
                var id = Number(card.getAttribute('data-posko-id'));
                var text = (card.getAttribute('data-search') || '').toLowerCase();
                var matched = q === '' || text.indexOf(q) !== -1;

                if (matched) {
                    card.classList.remove('hidden');
                    visibleCount++;
                    if (leafletMap && markersById[id] && !leafletMap.hasLayer(markersById[id])) {
                        markersById[id].addTo(leafletMap);
                    }
                } else {
                    card.classList.add('hidden');
                    if (leafletMap && markersById[id] && leafletMap.hasLayer(markersById[id])) {
                        leafletMap.removeLayer(markersById[id]);
                    }
                }
            });

            if (poskoVisibleCountEl) {
                poskoVisibleCountEl.textContent = String(visibleCount);
            }

            if (visibleCount === 0) {
                if (poskoCardListEl) poskoCardListEl.classList.add('hidden');
                if (poskoEmptyEl) poskoEmptyEl.classList.remove('hidden');
            } else {
                if (poskoCardListEl) poskoCardListEl.classList.remove('hidden');
                if (poskoEmptyEl) poskoEmptyEl.classList.add('hidden');
                fitAllVisibleMarkers();
            }
        }

        if (poskoSearch) {
            poskoSearch.addEventListener('input', filterPoskoCards);
        }

        if (poskoClearBtn) {
            poskoClearBtn.addEventListener('click', function () {
                poskoSearch.value = '';
                filterPoskoCards();
                poskoSearch.focus();
            });
        }

        if (poskoResetBtn) {
            poskoResetBtn.addEventListener('click', function () {
                if (poskoSearch) poskoSearch.value = '';
                filterPoskoCards();
            });
        }

        // Rumus Jarak Haversine (dalam km) untuk fitur "Urutkan dari Lokasi Saya"
        function haversineKm(lat1, lon1, lat2, lon2) {
            var toRad = function (deg) { return (deg * Math.PI) / 180; };
            var R = 6371;
            var dLat = toRad(lat2 - lat1);
            var dLon = toRad(lon2 - lon1);
            var a = Math.sin(dLat / 2) * Math.sin(dLat / 2)
                + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2))
                * Math.sin(dLon / 2) * Math.sin(dLon / 2);
            return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
        }

        function showGeoStatus(message, isError) {
            if (!poskoGeoStatus) return;
            poskoGeoStatus.textContent = message;
            poskoGeoStatus.className = isError
                ? 'text-xs px-3.5 py-2.5 rounded-xl border bg-amber-50/90 border-amber-200 text-amber-900'
                : 'text-xs px-3.5 py-2.5 rounded-xl border bg-emerald-50/80 border-forest/25 text-forest font-medium';
        }

        function sortPoskoByCoordinates(userLat, userLng) {
            var scored = poskoCards.map(function (card) {
                var lat = parseFloat(card.getAttribute('data-lat'));
                var lng = parseFloat(card.getAttribute('data-lng'));
                var dist = haversineKm(userLat, userLng, lat, lng);
                return { card: card, dist: dist, id: Number(card.getAttribute('data-posko-id')) };
            });

            scored.sort(function (a, b) { return a.dist - b.dist; });

            scored.forEach(function (entry) {
                if (poskoCardListEl) {
                    poskoCardListEl.appendChild(entry.card);
                }
                var badge = entry.card.querySelector('.posko-distance-badge');
                if (badge) {
                    var formatted = entry.dist < 1
                        ? Math.round(entry.dist * 1000) + ' m'
                        : entry.dist.toFixed(1).replace('.', ',') + ' km';
                    badge.textContent = formatted + ' dari Anda';
                    badge.classList.remove('hidden');
                }
            });

            poskoCards = scored.map(function (s) { return s.card; });

            if (leafletMap && window.L) {
                if (userLocationMarker) {
                    userLocationMarker.setLatLng([userLat, userLng]);
                } else {
                    userLocationMarker = window.L.circleMarker([userLat, userLng], {
                        radius: 8,
                        color: '#FAF9F6',
                        weight: 2.5,
                        fillColor: '#2563EB',
                        fillOpacity: 0.95,
                    }).addTo(leafletMap).bindPopup('<strong>Lokasi Anda Saat Ini</strong>');
                }
            }

            if (scored.length > 0) {
                var nearest = scored[0];
                var nearestName = nearest.card.querySelector('h3') ? nearest.card.querySelector('h3').textContent.trim() : 'Posko terdekat';
                selectPosko(nearest.id, true);
                showGeoStatus('Diurutkan berdasarkan jarak terdekat. Posko terdekat: ' + nearestName + ' (' + nearest.dist.toFixed(1).replace('.', ',') + ' km).', false);
            }
        }

        // Ekspos helper untuk kemudahan pengujian terotomasi
        window.__pojokBerbagiPosko = {
            selectPosko: selectPosko,
            sortPoskoByCoordinates: sortPoskoByCoordinates,
            haversineKm: haversineKm,
        };

        if (poskoLocateBtn) {
            poskoLocateBtn.addEventListener('click', function () {
                if (!navigator.geolocation) {
                    showGeoStatus('Peramban Anda belum mendukung fitur deteksi lokasi. Silakan gunakan kolom pencarian wilayah posko di atas.', true);
                    return;
                }

                poskoLocateBtn.disabled = true;
                if (poskoLocateLabel) poskoLocateLabel.textContent = 'Mendeteksi lokasi...';

                navigator.geolocation.getCurrentPosition(
                    function (pos) {
                        poskoLocateBtn.disabled = false;
                        if (poskoLocateLabel) poskoLocateLabel.textContent = 'Urutkan dari Lokasi Saya';
                        sortPoskoByCoordinates(pos.coords.latitude, pos.coords.longitude);
                    },
                    function () {
                        poskoLocateBtn.disabled = false;
                        if (poskoLocateLabel) poskoLocateLabel.textContent = 'Urutkan dari Lokasi Saya';
                        showGeoStatus('Izin akses lokasi tidak diberikan atau tidak tersedia. Daftar posko tetap ditampilkan dalam urutan standar.', true);
                    },
                    { enableHighAccuracy: false, timeout: 8000, maximumAge: 60000 }
                );
            });
        }

        // ═══════════════════ 3. PENGHITUNG KARAKTER & LOADING FORM KONTAK (PBI-032) ═══════════════════
        var contactForm = document.getElementById('contact-support-form');
        var msgInput = document.getElementById('contact-message');
        var charCounter = document.getElementById('contact-char-counter');
        var submitBtn = document.getElementById('contact-submit-btn');
        var submitLabel = document.getElementById('contact-submit-label');
        var submitArrow = document.getElementById('contact-submit-arrow');
        var submitSpinner = document.getElementById('contact-submit-spinner');

        function updateCharCount() {
            if (!msgInput || !charCounter) return;
            charCounter.textContent = (msgInput.value || '').length + ' / 2000';
        }

        if (msgInput) {
            msgInput.addEventListener('input', updateCharCount);
            updateCharCount();
        }

        if (contactForm && submitBtn) {
            contactForm.addEventListener('submit', function () {
                submitBtn.disabled = true;
                if (submitLabel) submitLabel.textContent = 'Mengirim pesan...';
                if (submitArrow) submitArrow.classList.add('hidden');
                if (submitSpinner) submitSpinner.classList.remove('hidden');
            });
        }
    })();
</script>
@endpush
