<?php

namespace Database\Seeders;

use App\Models\TransitPost;
use Illuminate\Database\Seeder;

class TransitPostSeeder extends Seeder
{
    /**
     * Seed daftar lokasi & koordinat Posko Transit PojokBerbagi (PBI-033 • F-11).
     */
    public function run(): void
    {
        foreach (self::defaultPosts() as $post) {
            TransitPost::updateOrCreate(
                ['name' => $post['name']],
                $post
            );
        }
    }

    /**
     * Data awal 5 titik Posko Transit lengkap dengan koordinat valid (wilayah Bandung Raya).
     */
    public static function defaultPosts(): array
    {
        return [
            [
                'name' => 'Posko Transit Pusat',
                'address' => 'Jl. Ir. H. Juanda No. 84, Lebakgede, Kec. Coblong, Kota Bandung',
                'city_or_area' => 'Bandung Pusat (Coblong)',
                'latitude' => -6.8914800,
                'longitude' => 107.6131200,
                'operating_hours' => 'Senin – Sabtu, 08.00 – 16.30 WIB',
                'officer_name' => 'Ibu Ratna Sari',
                'officer_phone' => '0812-3400-1101',
                'is_active' => true,
            ],
            [
                'name' => 'Posko Transit Sektor Utara',
                'address' => 'Jl. Dr. Setiabudi No. 193, Gegerkalong, Kec. Sukasari, Kota Bandung',
                'city_or_area' => 'Bandung Utara (Sukasari)',
                'latitude' => -6.8634200,
                'longitude' => 107.5941800,
                'operating_hours' => 'Senin – Jumat, 09.00 – 16.00 WIB',
                'officer_name' => 'Bapak Hendra Wijaya',
                'officer_phone' => '0812-3400-2202',
                'is_active' => true,
            ],
            [
                'name' => 'Posko Transit Sektor Selatan',
                'address' => 'Jl. Telekomunikasi No. 1, Terusan Buahbatu, Dayeuhkolot, Kab. Bandung',
                'city_or_area' => 'Bandung Selatan (Buahbatu – Dayeuhkolot)',
                'latitude' => -6.9732500,
                'longitude' => 107.6303400,
                'operating_hours' => 'Selasa – Sabtu, 08.30 – 15.30 WIB',
                'officer_name' => 'Kak Nadia Putri',
                'officer_phone' => '0812-3400-3303',
                'is_active' => true,
            ],
            [
                'name' => 'Posko Transit Sektor Timur',
                'address' => 'Jl. A.H. Nasution No. 105, Cipadung, Kec. Cibiru, Kota Bandung',
                'city_or_area' => 'Bandung Timur (Cibiru)',
                'latitude' => -6.9311200,
                'longitude' => 107.7176400,
                'operating_hours' => 'Senin – Sabtu, 08.00 – 15.00 WIB',
                'officer_name' => 'Bapak Arif Nugroho',
                'officer_phone' => '0812-3400-4404',
                'is_active' => true,
            ],
            [
                'name' => 'Posko Transit Sektor Barat',
                'address' => 'Jl. Raya Cibabat No. 310, Cibabat, Kec. Cimahi Utara, Kota Cimahi',
                'city_or_area' => 'Bandung Barat – Cimahi',
                'latitude' => -6.8809500,
                'longitude' => 107.5512800,
                'operating_hours' => 'Senin – Jumat, 08.30 – 16.00 WIB',
                'officer_name' => 'Ibu Dewi Lestari',
                'officer_phone' => '0812-3400-5505',
                'is_active' => true,
            ],
        ];
    }
}
