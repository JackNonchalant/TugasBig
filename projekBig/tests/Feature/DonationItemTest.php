<?php

namespace Tests\Feature;

use App\Models\DonationItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DonationItemTest extends TestCase
{
    use RefreshDatabase;

    protected User $donor;
    protected User $beneficiary;
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->donor = User::create([
            'name' => 'Donatur Test',
            'email' => 'donor@test.com',
            'password' => Hash::make('password123'),
            'role' => 'donor',
        ]);

        $this->beneficiary = User::create([
            'name' => 'Penerima Test',
            'email' => 'beneficiary@test.com',
            'password' => Hash::make('password123'),
            'role' => 'beneficiary',
        ]);

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
    }

    public function test_donor_can_view_item_creation_form_with_posko_list(): void
    {
        $response = $this->actingAs($this->donor)->get('/items/create');
        $response->assertStatus(200);
        $response->assertSee('Posting Barang Donasi Pendidikan');
        $response->assertSee('Posko Transit Pusat');
        $response->assertSee('Posko Transit Sektor Utara');
        $response->assertSee('Tanggal Penyerahan ke Posko Transit');
    }

    public function test_beneficiary_cannot_access_item_creation_form(): void
    {
        $response = $this->actingAs($this->beneficiary)->get('/items/create');
        $response->assertStatus(403);
    }

    /**
     * Pengujian 8 & 9 & PBI-003: Donatur dapat mengisi dan mengirim form posting barang
     * beserta lokasi posko transit dan tanggal penyerahan, serta data tersimpan di database.
     */
    public function test_donor_can_post_donation_item_and_persisted_in_database(): void
    {
        $tanggalPenyerahan = now()->addDays(2)->toDateString();

        $itemData = [
            'nama_barang' => 'Kamus Lengkap Bahasa Indonesia',
            'kategori' => 'Buku Pelajaran & Referensi',
            'deskripsi' => 'Kamus edisi terbaru, kondisi sangat terawat dan siap pakai.',
            'kondisi' => 'Sangat Baik',
            'jumlah' => 3,
            'lokasi_posko' => 'Posko Transit Pusat',
            'tanggal_penyerahan' => $tanggalPenyerahan,
        ];

        $response = $this->actingAs($this->donor)->post('/items', $itemData);

        $this->assertDatabaseHas('donation_items', [
            'user_id' => $this->donor->id,
            'nama_barang' => 'Kamus Lengkap Bahasa Indonesia',
            'kategori' => 'Buku Pelajaran & Referensi',
            'kondisi' => 'Sangat Baik',
            'jumlah' => 3,
            'lokasi_posko' => 'Posko Transit Pusat',
            'status' => 'Menunggu Verifikasi Transit',
        ]);

        $item = DonationItem::where('nama_barang', 'Kamus Lengkap Bahasa Indonesia')->first();
        $this->assertNotNull($item);
        $this->assertEquals($tanggalPenyerahan, $item->tanggal_penyerahan->toDateString());

        $response->assertRedirect(route('items.show', $item->id));
        $response->assertSessionHas('success');
    }

    /**
     * Pengujian 10: Foto barang berhasil diunggah dan disimpan di Laravel Storage.
     */
    public function test_item_photo_can_be_uploaded_and_saved_to_storage(): void
    {
        Storage::fake('public');

        $jpegContent = base64_decode('/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////wgALCAABAAEBAREA/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxA=');
        $file = UploadedFile::fake()->createWithContent('buku_tematik.jpg', $jpegContent);

        $response = $this->actingAs($this->donor)->post('/items', [
            'nama_barang' => 'Buku Tematik SD Kelas 1',
            'kategori' => 'Buku Pelajaran & Referensi',
            'deskripsi' => 'Buku kurikulum merdeka SD kelas 1 lengkap.',
            'kondisi' => 'Baru',
            'jumlah' => 5,
            'lokasi_posko' => 'Posko Transit Sektor Utara',
            'tanggal_penyerahan' => now()->addDay()->toDateString(),
            'foto' => $file,
        ]);

        $item = DonationItem::where('nama_barang', 'Buku Tematik SD Kelas 1')->first();
        $this->assertNotNull($item);
        $this->assertNotNull($item->foto);

        Storage::disk('public')->assertExists($item->foto);
        $response->assertRedirect(route('items.show', $item->id));
    }

    /**
     * Pengujian 11 & PBI-003 Acceptance Criteria 2:
     * Detail barang berhasil menampilkan data beserta lokasi posko dan jadwal penyerahan.
     */
    public function test_item_detail_displays_correct_data_including_lokasi_and_jadwal(): void
    {
        $tanggal = now()->addDays(3);

        $item = DonationItem::create([
            'user_id' => $this->donor->id,
            'nama_barang' => 'Atlas Dunia Indonesia & Mancanegara',
            'kategori' => 'Buku Pelajaran & Referensi',
            'deskripsi' => 'Atlas edisi terbaru warna-warni untuk pelajaran Geografi.',
            'kondisi' => 'Sangat Baik',
            'jumlah' => 2,
            'lokasi_posko' => 'Posko Transit Sektor Selatan',
            'tanggal_penyerahan' => $tanggal->toDateString(),
            'status' => 'tersedia',
        ]);

        $response = $this->actingAs($this->beneficiary)->get('/items/' . $item->id);

        $response->assertStatus(200);
        $response->assertSee('Atlas Dunia Indonesia & Mancanegara');
        $response->assertSee('Buku Pelajaran & Referensi');
        $response->assertSee('Sangat Baik');
        $response->assertSee('Donatur Test');
        $response->assertSee('Posko Transit Sektor Selatan');
        $response->assertSee('Jl. Taman Belajar No. 8, Kompleks Balai Warga');
        $response->assertSee($tanggal->format('d M Y'));
    }

    public function test_item_detail_returns_404_when_item_does_not_exist(): void
    {
        $response = $this->actingAs($this->beneficiary)->get('/items/999999');
        $response->assertStatus(404);
    }

    public function test_validation_fails_when_required_fields_are_empty(): void
    {
        $response = $this->actingAs($this->donor)->post('/items', []);

        $response->assertSessionHasErrors([
            'nama_barang',
            'kategori',
            'deskripsi',
            'kondisi',
            'jumlah',
            'lokasi_posko',
            'tanggal_penyerahan',
        ]);
    }

    /**
     * PBI-003 Technical Task 5:
     * Validasi tanggal penyerahan (tidak boleh masa lalu) dan pilihan lokasi posko (harus valid).
     */
    public function test_validation_rejects_invalid_lokasi_posko_and_past_tanggal_penyerahan(): void
    {
        $response = $this->actingAs($this->donor)->post('/items', [
            'nama_barang' => 'Paket Buku Cerita',
            'kategori' => 'Buku Pelajaran & Referensi',
            'deskripsi' => 'Buku cerita anak layak baca.',
            'kondisi' => 'Sangat Baik',
            'jumlah' => 2,
            'lokasi_posko' => 'Posko Tidak Terdaftar',
            'tanggal_penyerahan' => now()->subDay()->toDateString(),
        ]);

        $response->assertSessionHasErrors(['lokasi_posko', 'tanggal_penyerahan']);
    }

    public function test_initial_status_is_menunggu_verifikasi_transit_and_validates_required_fields(): void
    {
        $emptyResponse = $this->actingAs($this->donor)->post('/items', []);
        $emptyResponse->assertSessionHasErrors([
            'nama_barang',
            'kategori',
            'deskripsi',
            'kondisi',
            'jumlah',
            'lokasi_posko',
            'tanggal_penyerahan',
        ]);

        $invalidResponse = $this->actingAs($this->donor)->post('/items', [
            'nama_barang' => 'Buku Matematika',
            'kategori' => 'Buku Pelajaran & Referensi',
            'deskripsi' => 'Buku bagus',
            'kondisi' => 'Kondisi Rusak',
            'jumlah' => 0,
            'lokasi_posko' => 'Posko Transit Pusat',
            'tanggal_penyerahan' => now()->toDateString(),
        ]);
        $invalidResponse->assertSessionHasErrors(['kondisi', 'jumlah']);

        $validData = [
            'nama_barang' => 'Ensiklopedia Sains Anak Bergambar',
            'kategori' => 'Buku Pelajaran & Referensi',
            'deskripsi' => '1 set ensiklopedia sains lengkap 5 jilid kondisi sangat bagus.',
            'kondisi' => 'Sangat Baik',
            'jumlah' => 1,
            'lokasi_posko' => 'Posko Transit Sektor Timur',
            'tanggal_penyerahan' => now()->addDays(2)->toDateString(),
        ];

        $storeResponse = $this->actingAs($this->donor)->post('/items', $validData);

        $this->assertDatabaseHas('donation_items', [
            'user_id' => $this->donor->id,
            'nama_barang' => 'Ensiklopedia Sains Anak Bergambar',
            'kategori' => 'Buku Pelajaran & Referensi',
            'kondisi' => 'Sangat Baik',
            'jumlah' => 1,
            'lokasi_posko' => 'Posko Transit Sektor Timur',
            'status' => 'Menunggu Verifikasi Transit',
        ]);

        $item = DonationItem::where('nama_barang', 'Ensiklopedia Sains Anak Bergambar')->first();
        $this->assertEquals('Menunggu Verifikasi Transit', $item->status);
        $storeResponse->assertRedirect(route('items.show', $item->id));
        $storeResponse->assertSessionHas('success');
    }
}
