@extends('layouts.app')

@section('title', 'Ajukan Klaim - ' . $item->nama_barang)

@section('content')
<div class="max-w-5xl mx-auto px-5 sm:px-8 py-10">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between gap-4 mb-6">
        <nav class="flex items-center gap-2 text-xs text-warm min-w-0">
            <a href="{{ route('katalog.index') }}" class="hover:text-forest transition-colors shrink-0">Katalog</a>
            <span>/</span>
            <a href="{{ route('items.show', $item->id) }}" class="hover:text-forest transition-colors truncate max-w-[180px] sm:max-w-xs">{{ $item->nama_barang }}</a>
            <span>/</span>
            <span class="text-ink font-semibold shrink-0">Ajukan Klaim</span>
        </nav>

        <a href="{{ route('items.show', $item->id) }}" class="group inline-flex items-center gap-1.5 text-xs font-semibold text-warm hover:text-forest transition-colors shrink-0">
            <svg class="w-4 h-4 transition-transform duration-300 group-hover:-translate-x-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Detail
        </a>
    </div>

    <!-- Header -->
    <div class="pb-6 border-b border-stone-200 mb-8 rise">
        <p class="flex items-center gap-3 text-[11px] font-semibold uppercase tracking-[.18em] text-ochre mb-2">
            <span class="h-px w-8 bg-ochre"></span>
            Pengajuan Permohonan Klaim
        </p>
        <h1 class="font-display text-3xl sm:text-4xl tracking-tight text-ink">
            Formulir klaim <em class="text-ochre">sarana belajar.</em>
        </h1>
        <p class="text-sm text-warm mt-2 max-w-2xl leading-relaxed">
            Lengkapi berkas bukti kebutuhan dan catatan urgensi di bawah ini. Saat permohonan dikirim, kuota barang akan dikunci secara otomatis untuk mencegah klaim ganda selama proses verifikasi Tim Posko Transit.
        </p>
    </div>

    @if (session('error'))
        <div class="mb-6 flex items-center gap-3 p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 text-sm">
            <span class="w-2 h-2 rounded-full bg-red-600 shrink-0"></span>
            <p class="font-medium">{{ session('error') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 text-sm">
            <p class="font-semibold mb-1.5">Mohon periksa kembali isian formulir berikut:</p>
            <ul class="list-disc list-inside space-y-1 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 items-start">
        <!-- Ringkasan Barang (Kiri) -->
        <aside class="lg:col-span-2 bg-white rounded-2xl border border-stone-200 overflow-hidden rise">
            <div class="aspect-[4/3] bg-cream overflow-hidden">
                @if ($item->foto_url)
                    <img src="{{ $item->foto_url }}" alt="{{ $item->nama_barang }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex flex-col items-center justify-center text-stone-400 p-4 text-center">
                        <span class="font-display text-2xl italic text-stone-500">{{ $item->kategori }}</span>
                        <span class="text-xs mt-1">Foto Barang Edukasi</span>
                    </div>
                @endif
            </div>

            <div class="p-5 space-y-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold uppercase tracking-[.12em] bg-ochre/10 text-ochre border border-ochre/20">
                            {{ $item->kategori }}
                        </span>
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-paper text-warm border border-stone-200">
                            Kondisi: {{ $item->kondisi }}
                        </span>
                    </div>
                    <h2 class="font-display text-2xl leading-tight text-ink">{{ $item->nama_barang }}</h2>
                </div>

                <div class="grid grid-cols-2 gap-3 p-3.5 rounded-xl bg-paper border border-stone-200 text-xs">
                    <div>
                        <span class="text-warm block">Sisa Kuota Tersedia</span>
                        <span class="font-display text-2xl text-forest leading-none mt-1 inline-block">{{ $item->sisa_kuota }}</span>
                        <span class="text-warm">unit</span>
                    </div>
                    <div>
                        <span class="text-warm block">Total Donasi</span>
                        <span class="font-semibold text-ink text-sm mt-1.5 inline-block">{{ $item->jumlah }} unit</span>
                        @if ($item->jumlah_dikunci > 0)
                            <span class="block text-[11px] text-amber-700 mt-0.5">{{ $item->jumlah_dikunci }} unit dikunci</span>
                        @endif
                    </div>
                </div>

                <div class="space-y-2 text-xs text-warm pt-2 border-t border-stone-200/80">
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-forest shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>{{ $item->lokasi_posko ?? 'Posko Transit Pusat' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-forest shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Donatur: <strong class="text-ink">{{ $item->donor->name ?? 'Donatur PojokBerbagi' }}</strong></span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Form Pengajuan (Kanan) -->
        <section class="lg:col-span-3 bg-white rounded-2xl border border-stone-200 p-6 sm:p-8 rise">
            <form id="claim-form" action="{{ route('claims.store', $item->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Jumlah Unit -->
                <div>
                    <label for="jumlah_diklaim" class="block text-xs font-semibold uppercase tracking-[.12em] text-ink mb-2">
                        Jumlah Unit yang Diajukan <span class="text-red-600">*</span>
                    </label>
                    <div class="flex items-center gap-3">
                        <input
                            type="number"
                            id="jumlah_diklaim"
                            name="jumlah_diklaim"
                            min="1"
                            max="{{ $item->sisa_kuota }}"
                            value="{{ old('jumlah_diklaim', 1) }}"
                            required
                            class="w-32 px-4 py-2.5 rounded-xl bg-paper border border-stone-300 text-sm font-semibold text-ink focus:outline-none focus:ring-2 focus:ring-forest/25 focus:border-forest"
                        >
                        <span class="text-xs text-warm">Maksimal <strong class="text-ink">{{ $item->sisa_kuota }}</strong> unit tersedia</span>
                    </div>
                    @error('jumlah_diklaim')
                        <p class="mt-1.5 text-xs text-red-700 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Unggah Dokumen Bukti (PBI-023) -->
                <div>
                    <label for="dokumen_bukti" class="block text-xs font-semibold uppercase tracking-[.12em] text-ink mb-2">
                        Dokumen Bukti Kebutuhan <span class="text-red-600">*</span>
                    </label>
                    <p class="text-xs text-warm mb-3">
                        Unggah SKTM, surat keterangan sekolah, atau surat panti asuhan dalam format <strong>PDF</strong> atau <strong>JPG/JPEG</strong> (maks. 5 MB). Berkas disimpan secara privat dan hanya dapat dibuka oleh Anda serta Tim Posko Transit.
                    </p>

                    <label for="dokumen_bukti" class="block rounded-xl border-2 border-dashed border-stone-300 bg-paper hover:border-forest/60 hover:bg-cream/50 transition-colors p-5 cursor-pointer text-center">
                        <input
                            type="file"
                            id="dokumen_bukti"
                            name="dokumen_bukti"
                            accept=".pdf,.jpg,.jpeg,application/pdf,image/jpeg"
                            required
                            class="sr-only"
                        >
                        <svg class="w-8 h-8 mx-auto text-forest/70 mb-2" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        <span class="block text-sm font-semibold text-ink">Klik untuk memilih berkas bukti</span>
                        <span class="block text-[11px] text-warm mt-1">Format diterima: PDF, JPG, JPEG &bull; Maksimal 5 MB</span>
                        <span id="file-feedback" class="hidden mt-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-forest border border-forest/20"></span>
                    </label>
                    @error('dokumen_bukti')
                        <p class="mt-1.5 text-xs text-red-700 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Catatan Keterangan Kebutuhan (PBI-024) -->
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <label for="catatan_kebutuhan" class="block text-xs font-semibold uppercase tracking-[.12em] text-ink">
                            Catatan Keterangan Kebutuhan
                        </label>
                        <span id="char-counter" class="text-[11px] font-semibold text-warm tabular-nums">
                            0 / 500 karakter
                        </span>
                    </div>
                    <textarea
                        id="catatan_kebutuhan"
                        name="catatan_kebutuhan"
                        rows="5"
                        maxlength="500"
                        placeholder="Jelaskan urgensi bantuan, misalnya untuk siswa kelas berapa, kondisi saat ini, atau jumlah penerima yang membutuhkan..."
                        class="w-full px-4 py-3 rounded-xl bg-paper border border-stone-300 text-sm text-ink placeholder:text-stone-400 leading-relaxed focus:outline-none focus:ring-2 focus:ring-forest/25 focus:border-forest resize-y"
                    >{{ old('catatan_kebutuhan') }}</textarea>
                    <p class="mt-1.5 text-[11px] text-warm">
                        Catatan ini akan dibaca langsung oleh Tim Posko Transit pada panel verifikasi (maksimal 500 karakter).
                    </p>
                    @error('catatan_kebutuhan')
                        <p class="mt-1.5 text-xs text-red-700 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Info Mekanisme Locking -->
                <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200 text-xs text-amber-900 leading-relaxed">
                    <strong class="block mb-1">Informasi Penguncian Kuota Otomatis</strong>
                    Setelah tombol di bawah ditekan, sistem akan membuat nomor permohonan unik berstatus <strong>Menunggu Verifikasi Permohonan</strong> dan mengunci kuota barang secara instan. Jika permohonan ditolak oleh Tim Posko Transit, kuota akan dikembalikan ke katalog.
                </div>

                <!-- Actions -->
                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3 pt-2">
                    <a href="{{ route('items.show', $item->id) }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-xs font-semibold text-warm bg-paper hover:bg-cream border border-stone-300 transition-colors">
                        Batal
                    </a>
                    <button
                        type="submit"
                        id="btn-submit-claim"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold text-paper bg-forest hover:bg-forest-soft transition duration-300 active:scale-95 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed"
                    >
                        <span>Kirim Permohonan Klaim</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </button>
                </div>
            </form>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const textarea = document.getElementById('catatan_kebutuhan');
        const counter = document.getElementById('char-counter');
        const maxLen = 500;

        function updateCounter() {
            if (!textarea || !counter) return;
            const len = textarea.value.length;
            counter.textContent = `${len} / ${maxLen} karakter`;
            counter.classList.remove('text-warm', 'text-amber-700', 'text-red-700');
            if (len >= maxLen) {
                counter.classList.add('text-red-700');
            } else if (len >= 450) {
                counter.classList.add('text-amber-700');
            } else {
                counter.classList.add('text-warm');
            }
        }

        if (textarea) {
            textarea.addEventListener('input', updateCounter);
            updateCounter();
        }

        const fileInput = document.getElementById('dokumen_bukti');
        const fileFeedback = document.getElementById('file-feedback');

        if (fileInput && fileFeedback) {
            fileInput.addEventListener('change', function () {
                const file = fileInput.files && fileInput.files[0];
                if (!file) {
                    fileFeedback.classList.add('hidden');
                    return;
                }

                const sizeKB = Math.round(file.size / 1024);
                const sizeText = sizeKB >= 1024 ? `${(sizeKB / 1024).toFixed(2)} MB` : `${sizeKB} KB`;
                fileFeedback.textContent = `Dipilih: ${file.name} (${sizeText})`;
                fileFeedback.classList.remove('hidden', 'bg-red-50', 'text-red-700', 'border-red-200');
                fileFeedback.classList.add('bg-emerald-50', 'text-forest', 'border-forest/20');

                if (file.size > 5 * 1024 * 1024) {
                    fileFeedback.textContent = `Ukuran terlalu besar: ${file.name} (${sizeText}, maks. 5 MB)`;
                    fileFeedback.classList.remove('bg-emerald-50', 'text-forest', 'border-forest/20');
                    fileFeedback.classList.add('bg-red-50', 'text-red-700', 'border-red-200');
                }
            });
        }

        const form = document.getElementById('claim-form');
        const submitBtn = document.getElementById('btn-submit-claim');
        if (form && submitBtn) {
            form.addEventListener('submit', function () {
                submitBtn.disabled = true;
                submitBtn.querySelector('span').textContent = 'Mengirim & Mengunci Kuota...';
            });
        }
    })();
</script>
@endpush