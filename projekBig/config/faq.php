<?php

/*
|--------------------------------------------------------------------------
| PBI-031 • F-11 — Data FAQ & Informasi Kontak PojokBerbagi
|--------------------------------------------------------------------------
| Data dipisahkan dari tampilan agar mudah dikelola, atau nantinya
| dipindahkan ke tabel database / API tanpa mengubah view.
*/

return [

    'items' => [
        [
            'id' => 'syarat-barang',
            'kategori' => 'Syarat Barang',
            'pertanyaan' => 'Barang bekas seperti apa yang dianggap layak pakai untuk didonasikan?',
            'jawaban' => 'Barang dianggap layak pakai bila masih utuh, bersih, dan berfungsi. Buku pelajaran halamannya lengkap dan tidak basah atau berjamur, seragam sudah dicuci tanpa sobekan besar, dan alat tulis atau perangkat belajar masih dapat digunakan. Bila ragu, sertakan foto yang jelas agar Tim Posko Transit dapat menilainya.',
        ],
        [
            'id' => 'cara-donasi',
            'kategori' => 'Cara Donasi',
            'pertanyaan' => 'Bagaimana cara mengajukan donasi barang di PojokBerbagi?',
            'jawaban' => 'Daftar atau masuk sebagai Donatur, lalu buka menu "Posting Donasi". Isi nama barang, kategori, deskripsi, kondisi, jumlah, unggah foto, kemudian pilih lokasi posko transit dan tanggal penyerahan. Setelah dikirim, postingan berstatus "Menunggu Verifikasi Transit".',
        ],
        [
            'id' => 'pengantaran',
            'kategori' => 'Pengantaran',
            'pertanyaan' => 'Bagaimana metode pengantaran barang ke posko transit?',
            'jawaban' => 'Saat ini barang diantar langsung oleh donatur ke posko transit yang dipilih pada formulir, sesuai tanggal penyerahan dan jam operasional posko. Jika berhalangan hadir pada tanggal tersebut, hubungi petugas posko agar jadwal dapat disesuaikan. Layanan penjemputan untuk donasi dalam jumlah besar dapat dikoordinasikan langsung dengan admin.',
        ],
        [
            'id' => 'barang-ditolak',
            'kategori' => 'Syarat Barang',
            'pertanyaan' => 'Barang apa saja yang tidak dapat diterima?',
            'jawaban' => 'Kami tidak menerima barang yang rusak berat, kotor atau berbau, buku dengan banyak halaman hilang, seragam sobek, perangkat elektronik yang mati total, serta barang di luar kebutuhan pendidikan seperti makanan, obat-obatan, atau pakaian non-sekolah.',
        ],
        [
            'id' => 'waktu-verifikasi',
            'kategori' => 'Verifikasi',
            'pertanyaan' => 'Berapa lama proses verifikasi barang oleh posko transit?',
            'jawaban' => 'Verifikasi fisik biasanya selesai dalam 1–3 hari kerja setelah barang diterima di posko. Setelah lolos pemeriksaan, status berubah menjadi "Tersedia" dan barang tampil di katalog untuk penerima manfaat.',
        ],
        [
            'id' => 'pantau-status',
            'kategori' => 'Verifikasi',
            'pertanyaan' => 'Bagaimana saya memantau status barang yang sudah didonasikan?',
            'jawaban' => 'Buka Dashboard Donatur untuk melihat seluruh barang beserta statusnya, mulai dari "Menunggu Verifikasi Transit", "Tersedia", "Dalam Proses Penyaluran", hingga "Disalurkan". Setiap perubahan status juga dikirimkan melalui menu Notifikasi.',
        ],
        [
            'id' => 'biaya',
            'kategori' => 'Cara Donasi',
            'pertanyaan' => 'Apakah ada biaya untuk berdonasi atau menerima barang?',
            'jawaban' => 'Tidak ada biaya apa pun. PojokBerbagi gratis untuk donatur maupun penerima manfaat. Biaya yang mungkin timbul hanyalah ongkos pribadi Anda saat mengantar barang ke posko transit.',
        ],
        [
            'id' => 'hubungi-admin',
            'kategori' => 'Bantuan',
            'pertanyaan' => 'Bagaimana cara menghubungi admin jika ada kendala?',
            'jawaban' => 'Anda dapat menghubungi admin melalui email atau WhatsApp yang tercantum pada bagian "Masih butuh bantuan?" di bawah halaman ini, atau menghubungi langsung petugas posko transit sesuai nomor kontak masing-masing posko.',
        ],
    ],

    'kontak' => [
        'email' => 'halo@pojokberbagi.id',
        'whatsapp' => '0812-3400-1100',
        'whatsapp_link' => 'https://wa.me/6281234001100',
        'jam_layanan' => 'Senin – Jumat, 08.00 – 17.00 WIB',
    ],

];
