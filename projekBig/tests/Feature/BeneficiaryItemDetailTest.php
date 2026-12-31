<?php

namespace Tests\Feature;

use App\Models\DonationItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BeneficiaryItemDetailTest extends TestCase
{
    use RefreshDatabase;

    protected User $donor;
    protected User $beneficiary;

    protected function setUp(): void
    {
        parent::setUp();

        $this->donor = User::create([
            'name' => 'Donatur Uji',
            'email' => 'donatur.uji@test.com',
            'password' => Hash::make('password123'),
            'role' => 'donor',
        ]);

        $this->beneficiary = User::create([
            'name' => 'Penerima Manfaat Uji',
            'email' => 'beneficiary.uji@test.com',
            'password' => Hash::make('password123'),
            'role' => 'beneficiary',
        ]);
    }

    /**
     * PBI-020 AC 1 & AC 2 (stok > 0):
     * Halaman detail menampilkan kondisi barang, jumlah tersedia, lokasi posko transit,
     * dan tombol Ajukan Klaim aktif saat stok > 0 dan status tersedia.
     */
    public function test_beneficiary_sees_condition_stock_posko_and_active_claim_button_when_in_stock(): void
    {
        $item = DonationItem::create([
            'user_id' => $this->donor->id,
            'nama_barang' => 'Seragam SD Merah Putih',
            'kategori' => 'Seragam & Sepatu Sekolah',
            'deskripsi' => 'Seragam ukuran M bersih dan layak pakai.',
            'kondisi' => 'Sangat Baik',
            'jumlah' => 5,
            'lokasi_posko' => 'Posko Transit Dago (Jl. Ir. H. Juanda No. 120, Bandung)',
            'jadwal_penyerahan' => now()->addDays(2)->format('Y-m-d'),
            'status' => 'tersedia',
        ]);

        $response = $this->actingAs($this->beneficiary)->get(route('items.show', $item->id));

        $response->assertStatus(200);
        $response->assertSee('Kondisi: Sangat Baik');
        $response->assertSee('Jumlah Tersedia');
        $response->assertSee('5');
        $response->assertSee('Posko Transit Dago (Jl. Ir. H. Juanda No. 120, Bandung)');
        $response->assertSee('Ajukan Klaim');
        $response->assertSee('action="' . route('items.claim', $item->id) . '"', false);
        $response->assertDontSee('disabled', false);

        // Pengajuan klaim berhasil saat stok > 0
        $claimResponse = $this->actingAs($this->beneficiary)->post(route('items.claim', $item->id));
        $claimResponse->assertRedirect(route('items.show', $item->id));
        $claimResponse->assertSessionHas('success');
    }

    /**
     * PBI-020 AC 2 (stok == 0):
     * Tombol ajukan klaim nonaktif (disabled) jika stok barang bernilai nol,
     * dan endpoint claim menolak pengajuan dengan pesan error.
     */
    public function test_claim_button_is_disabled_and_claim_rejected_when_stock_is_zero(): void
    {
        $item = DonationItem::create([
            'user_id' => $this->donor->id,
            'nama_barang' => 'Tas Ransel Sekolah SMP',
            'kategori' => 'Tas & Perlengkapan Belajar',
            'deskripsi' => 'Tas ransel warna hitam resleting berfungsi baik.',
            'kondisi' => 'Layak Pakai',
            'jumlah' => 0,
            'lokasi_posko' => 'Posko Transit Pusat (Jl. Pendidikan No. 45, Bandung)',
            'jadwal_penyerahan' => now()->addDays(2)->format('Y-m-d'),
            'status' => 'tersedia',
        ]);

        $response = $this->actingAs($this->beneficiary)->get(route('items.show', $item->id));

        $response->assertStatus(200);
        $response->assertSee('Kondisi: Layak Pakai');
        $response->assertSee('Stok Habis');
        $response->assertSee('Posko Transit Pusat (Jl. Pendidikan No. 45, Bandung)');
        $response->assertSee('Ajukan Klaim');
        $response->assertSee('id="btn-ajukan-klaim"', false);
        $response->assertSee('disabled', false);
        $response->assertSee('aria-disabled="true"', false);
        $response->assertDontSee('action="' . route('items.claim', $item->id) . '"', false);

        // Endpoint POST claim juga menolak saat stok 0
        $claimResponse = $this->actingAs($this->beneficiary)->post(route('items.claim', $item->id));
        $claimResponse->assertRedirect(route('items.show', $item->id));
        $claimResponse->assertSessionHas('error');
    }

    /**
     * Hanya penerima manfaat yang dapat mengakses endpoint claim.
     */
    public function test_donor_cannot_submit_claim_endpoint(): void
    {
        $item = DonationItem::create([
            'user_id' => $this->donor->id,
            'nama_barang' => 'Kalkulator Ilmiah SMA',
            'kategori' => 'Perangkat Elektronik & Belajar',
            'deskripsi' => 'Kalkulator berfungsi normal dengan baterai baru.',
            'kondisi' => 'Baru',
            'jumlah' => 2,
            'lokasi_posko' => 'Posko Transit Pusat (Jl. Pendidikan No. 45, Bandung)',
            'status' => 'tersedia',
        ]);

        $response = $this->actingAs($this->donor)->post(route('items.claim', $item->id));
        $response->assertStatus(403);
    }

    /**
     * PBI-021 AC 1 & AC 2:
     * Gambar barang dapat diperbesar melalui modal/galeri foto dan bersifat responsif pada mobile & desktop.
     */
    public function test_beneficiary_can_view_responsive_photo_gallery_and_zoom_modal(): void
    {
        $item = DonationItem::create([
            'user_id' => $this->donor->id,
            'nama_barang' => 'Sepatu Sekolah Hitam Ukuran 39',
            'kategori' => 'Seragam & Sepatu Sekolah',
            'deskripsi' => 'Sepatu hitam bersih, sol masih tebal dan kuat.',
            'kondisi' => 'Sangat Baik',
            'jumlah' => 2,
            'foto' => 'donations/sepatu-sekolah.jpg',
            'lokasi_posko' => 'Posko Transit Pusat (Jl. Pendidikan No. 45, Bandung)',
            'status' => 'tersedia',
        ]);

        $response = $this->actingAs($this->beneficiary)->get(route('items.show', $item->id));

        $response->assertStatus(200);
        $response->assertSee('id="open-photo-modal-btn"', false);
        $response->assertSee('Perbesar Foto');
        $response->assertSee('Buka Galeri');
        $response->assertSee('id="photo-gallery-modal"', false);
        $response->assertSee('id="photo-modal-image"', false);
        $response->assertSee('storage/donations/sepatu-sekolah.jpg');
        $response->assertSee('Galeri Foto Fisik');
        $response->assertSee('max-w-full', false);
        $response->assertSee('object-contain', false);
    }

    /**
     * PBI-021: Modal galeri tidak dirender bila barang belum memiliki foto.
     */
    public function test_photo_gallery_modal_not_rendered_when_item_has_no_photo(): void
    {
        $item = DonationItem::create([
            'user_id' => $this->donor->id,
            'nama_barang' => 'Buku Catatan Polos',
            'kategori' => 'Buku & Alat Tulis',
            'deskripsi' => '10 buku tulis baru belum dipakai.',
            'kondisi' => 'Baru',
            'jumlah' => 10,
            'foto' => null,
            'lokasi_posko' => 'Posko Transit Pusat (Jl. Pendidikan No. 45, Bandung)',
            'status' => 'tersedia',
        ]);

        $response = $this->actingAs($this->beneficiary)->get(route('items.show', $item->id));

        $response->assertStatus(200);
        $response->assertSee('Tidak ada foto barang yang diunggah');
        $response->assertDontSee('id="photo-gallery-modal"', false);
    }
}
