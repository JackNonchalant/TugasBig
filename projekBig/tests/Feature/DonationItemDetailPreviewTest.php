<?php

namespace Tests\Feature;

use App\Models\DonationItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DonationItemDetailPreviewTest extends TestCase
{
    use RefreshDatabase;

    protected User $owner;
    protected User $otherDonor;
    protected User $beneficiary;
    protected DonationItem $item;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::create([
            'name' => 'Aldi Donatur',
            'email' => 'aldi.donor@test.com',
            'password' => Hash::make('password123'),
            'role' => 'donor',
        ]);

        $this->otherDonor = User::create([
            'name' => 'Donatur Lain',
            'email' => 'other.donor@test.com',
            'password' => Hash::make('password123'),
            'role' => 'donor',
        ]);

        $this->beneficiary = User::create([
            'name' => 'Penerima Manfaat',
            'email' => 'penerima@test.com',
            'password' => Hash::make('password123'),
            'role' => 'beneficiary',
        ]);

        $this->item = DonationItem::create([
            'user_id' => $this->owner->id,
            'nama_barang' => 'Paket Buku Matematika SMP Kelas 8',
            'kategori' => 'Buku Pelajaran & Referensi',
            'deskripsi' => 'Buku lengkap semester 1 dan 2, kondisi rapi tanpa coretan.',
            'kondisi' => 'Sangat Baik',
            'jumlah' => 4,
            'foto' => 'donations/buku-matematika.jpg',
            'lokasi_posko' => 'Posko Transit Pusat (Jl. Pendidikan No. 45, Bandung)',
            'jadwal_penyerahan' => now()->addDays(2)->format('Y-m-d'),
            'status' => 'Menunggu Verifikasi Transit',
        ]);
    }

    /**
     * PBI-019 AC 1:
     * Halaman detail menampilkan nama, deskripsi, kondisi, foto, dan status postingan.
     */
    public function test_detail_page_displays_name_description_condition_photo_and_status(): void
    {
        $response = $this->actingAs($this->owner)->get(route('items.show', $this->item->id));

        $response->assertStatus(200);
        $response->assertSee('Paket Buku Matematika SMP Kelas 8');
        $response->assertSee('Buku lengkap semester 1 dan 2, kondisi rapi tanpa coretan.');
        $response->assertSee('Sangat Baik');
        $response->assertSee('storage/donations/buku-matematika.jpg');
        $response->assertSee('Menunggu Verifikasi Transit');
    }

    /**
     * PBI-019 AC 2:
     * Pemilik postingan melihat tombol pratinjau data di halaman detail dan dapat mengakses halaman pratinjau.
     */
    public function test_owner_sees_and_can_access_preview_data_button(): void
    {
        $detailResponse = $this->actingAs($this->owner)->get(route('items.show', $this->item->id));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('Pratinjau Data');
        $detailResponse->assertSee(route('items.preview', $this->item->id));

        $previewResponse = $this->actingAs($this->owner)->get(route('items.preview', $this->item->id));
        $previewResponse->assertStatus(200);
        $previewResponse->assertSee('Pratinjau Data');
        $previewResponse->assertSee('Paket Buku Matematika SMP Kelas 8');
        $previewResponse->assertSee('Buku lengkap semester 1 dan 2, kondisi rapi tanpa coretan.');
        $previewResponse->assertSee('Sangat Baik');
        $previewResponse->assertSee('Menunggu Verifikasi Transit');
        $previewResponse->assertSee('storage/donations/buku-matematika.jpg');
    }

    /**
     * PBI-019 AC 2 (Authorization):
     * Pengguna selain pemilik postingan tidak melihat tombol Pratinjau Data dan mendapat 403 saat mengakses URL preview.
     */
    public function test_non_owner_cannot_see_or_access_preview_data(): void
    {
        $detailOther = $this->actingAs($this->otherDonor)->get(route('items.show', $this->item->id));
        $detailOther->assertStatus(200);
        $detailOther->assertDontSee(route('items.preview', $this->item->id));

        $previewOther = $this->actingAs($this->otherDonor)->get(route('items.preview', $this->item->id));
        $previewOther->assertStatus(403);

        $previewBeneficiary = $this->actingAs($this->beneficiary)->get(route('items.preview', $this->item->id));
        $previewBeneficiary->assertStatus(403);
    }

    public function test_guest_is_redirected_to_login_when_accessing_preview(): void
    {
        $response = $this->get(route('items.preview', $this->item->id));
        $response->assertRedirect(route('login'));
    }
}
