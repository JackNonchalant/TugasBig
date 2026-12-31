<?php

namespace Tests\Feature;

use App\Models\Distribution;
use App\Models\DonationItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminF12ManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $donor;
    protected User $beneficiary;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name'        => 'Admin Posko F12',
            'email'       => 'admin.f12@test.com',
            'password'    => Hash::make('password123'),
            'role'        => 'admin',
            'status_akun' => 'aktif',
        ]);

        $this->donor = User::create([
            'name'        => 'Donatur F12',
            'email'       => 'donor.f12@test.com',
            'password'    => Hash::make('password123'),
            'role'        => 'donor',
            'status_akun' => 'aktif',
        ]);

        $this->beneficiary = User::create([
            'name'        => 'Penerima F12',
            'email'       => 'beneficiary.f12@test.com',
            'password'    => Hash::make('password123'),
            'role'        => 'beneficiary',
            'status_akun' => 'aktif',
        ]);
    }

    /**
     * PBI-034: KPI ringkasan statistik & endpoint agregasi otomatis berdasarkan transaksi selesai ('Disalurkan').
     */
    public function test_admin_dashboard_and_stats_endpoint_return_accurate_kpi(): void
    {
        DonationItem::create([
            'user_id'     => $this->donor->id,
            'nama_barang' => 'Buku Matematika Tersedia',
            'kategori'    => 'Buku Pelajaran & Referensi',
            'deskripsi'   => 'Tersedia untuk siswa.',
            'kondisi'     => 'Baru',
            'jumlah'      => 4,
            'status'      => 'tersedia',
        ]);

        $deliveredItem = DonationItem::create([
            'user_id'     => $this->donor->id,
            'nama_barang' => 'Seragam Sekolah Selesai',
            'kategori'    => 'Seragam & Sepatu Sekolah',
            'deskripsi'   => 'Sudah disalurkan.',
            'kondisi'     => 'Sangat Baik',
            'jumlah'      => 3,
            'status'      => 'Disalurkan',
        ]);

        Distribution::create([
            'donation_item_id' => $deliveredItem->id,
            'beneficiary_id'   => $this->beneficiary->id,
            'status'           => 'Disalurkan',
            'nomor_resi'       => 'TRN-F12-001',
            'processed_by'     => $this->admin->id,
            'distributed_at'   => now(),
        ]);

        // Dashboard admin menampilkan kartu KPI dan tombol Cetak Laporan PDF
        $dashboard = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $dashboard->assertStatus(200);
        $dashboard->assertSee('Jumlah Barang Tersedia');
        $dashboard->assertSee('Jumlah Barang Tersalurkan');
        $dashboard->assertSee('Total Penerima Manfaat');
        $dashboard->assertSee('Cetak Laporan PDF');

        // Endpoint agregasi JSON
        $stats = $this->actingAs($this->admin)->getJson(route('admin.dashboard.stats'));
        $stats->assertStatus(200)->assertJsonPath('kpi', [
            'barang_tersedia'        => 1,
            'unit_tersedia'          => 4,
            'barang_tersalurkan'     => 1,
            'unit_tersalurkan'       => 3,
            'total_penerima_manfaat' => 1,
            'penerima_terbantu'      => 1,
        ]);
    }

    /**
     * PBI-035: Moderasi & Soft Delete -> status menjadi Archived, tidak terhapus permanen, dan hilang dari katalog publik.
     */
    public function test_admin_can_soft_delete_and_archive_item_and_hides_from_public_catalog(): void
    {
        $spamItem = DonationItem::create([
            'user_id'     => $this->donor->id,
            'nama_barang' => 'Postingan Spam Iklan',
            'kategori'    => 'Lainnya',
            'deskripsi'   => 'Konten tidak pantas.',
            'kondisi'     => 'Baru',
            'jumlah'      => 2,
            'status'      => 'tersedia',
        ]);

        // Sebelum dimoderasi -> tampil di katalog publik
        $this->get(route('katalog.index'))->assertSee('Postingan Spam Iklan');

        // Admin menghapus/moderasi postingan
        $response = $this->actingAs($this->admin)
            ->delete(route('admin.items.archive', $spamItem->id), [
                'alasan' => 'Terindikasi spam.',
            ]);

        $response->assertRedirect();

        // Data masih tersimpan di database (Soft Delete) dengan status Archived
        $this->assertSoftDeleted('donation_items', ['id' => $spamItem->id]);
        $this->assertDatabaseHas('donation_items', [
            'id'     => $spamItem->id,
            'status' => DonationItem::STATUS_ARCHIVED,
        ]);

        // Notifikasi terkirim ke donatur
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->donor->id,
            'title'   => 'Postingan Barang Diarsipkan (Moderasi)',
        ]);

        // Hilang dari katalog publik, pencarian, dan halaman utama
        $this->flushSession();
        $this->get(route('katalog.index'))->assertDontSee('Postingan Spam Iklan');
        $this->get(route('katalog.index', ['search' => 'Spam']))->assertDontSee('Postingan Spam Iklan');
        $this->get(route('home'))->assertDontSee('Postingan Spam Iklan');
    }

    /**
     * PBI-036: Cetak & Unduh Laporan Penyaluran PDF oleh Admin.
     */
    public function test_admin_can_download_distribution_report_pdf(): void
    {
        $item = DonationItem::create([
            'user_id'     => $this->donor->id,
            'nama_barang' => 'Paket Buku IPA SMP',
            'kategori'    => 'Buku Pelajaran & Referensi',
            'deskripsi'   => 'Buku lengkap.',
            'kondisi'     => 'Sangat Baik',
            'jumlah'      => 2,
            'status'      => 'Disalurkan',
        ]);

        Distribution::create([
            'donation_item_id' => $item->id,
            'beneficiary_id'   => $this->beneficiary->id,
            'status'           => 'Disalurkan',
            'nomor_resi'       => 'TRN-PDF-001',
            'processed_by'     => $this->admin->id,
            'distributed_at'   => now(),
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.reports.distributions.pdf'));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    /**
     * Keamanan: Non-admin ditolak (403) pada semua endpoint F-12.
     */
    public function test_non_admin_is_forbidden_from_f12_endpoints(): void
    {
        $item = DonationItem::create([
            'user_id'     => $this->donor->id,
            'nama_barang' => 'Alat Tulis',
            'kategori'    => 'Buku & Alat Tulis',
            'deskripsi'   => 'Pensil dan buku tulis.',
            'kondisi'     => 'Baru',
            'jumlah'      => 5,
            'status'      => 'tersedia',
        ]);

        $this->actingAs($this->donor)->get(route('admin.dashboard.stats'))->assertStatus(403);
        $this->actingAs($this->donor)->get(route('admin.reports.distributions.pdf'))->assertStatus(403);
        $this->actingAs($this->donor)->delete(route('admin.items.archive', $item->id))->assertStatus(403);
        $this->actingAs($this->beneficiary)->get(route('admin.reports.distributions.pdf'))->assertStatus(403);
    }
}
