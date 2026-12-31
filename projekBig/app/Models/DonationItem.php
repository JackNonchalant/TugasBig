<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonationItem extends Model
{
    use HasFactory;

    protected $table = 'donation_items';

    /**
     * Daftar resmi titik lokasi Posko Transit PojokBerbagi (PBI-003).
     */
    public const POSKO_LIST = [
        'Posko Transit Pusat' => [
            'nama' => 'Posko Transit Pusat',
            'alamat' => 'Jl. Pendidikan No. 12, Gedung Literasi Lt. 1',
            'jam_operasional' => 'Senin – Sabtu, 08.00 – 16.30 WIB',
            'kontak' => '0812-3400-1101',
        ],
        'Posko Transit Sektor Utara' => [
            'nama' => 'Posko Transit Sektor Utara',
            'alamat' => 'Jl. Cendekia Raya No. 45, Ruang Komunitas A',
            'jam_operasional' => 'Senin – Jumat, 09.00 – 16.00 WIB',
            'kontak' => '0812-3400-2202',
        ],
        'Posko Transit Sektor Selatan' => [
            'nama' => 'Posko Transit Sektor Selatan',
            'alamat' => 'Jl. Taman Belajar No. 8, Kompleks Balai Warga',
            'jam_operasional' => 'Selasa – Sabtu, 08.30 – 15.30 WIB',
            'kontak' => '0812-3400-3303',
        ],
        'Posko Transit Sektor Timur' => [
            'nama' => 'Posko Transit Sektor Timur',
            'alamat' => 'Jl. Pustaka Harapan No. 21, Paviliun Terpadu',
            'jam_operasional' => 'Senin – Sabtu, 08.00 – 15.00 WIB',
            'kontak' => '0812-3400-4404',
        ],
    ];

    protected $fillable = [
        'user_id',
        'nama_barang',
        'kategori',
        'deskripsi',
        'kondisi',
        'jumlah',
        'jumlah_dikunci',
        'foto',
        'lokasi_posko',
        'jadwal_penyerahan',
        'tanggal_penyerahan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'jumlah_dikunci' => 'integer',
            'jadwal_penyerahan' => 'date',
            'tanggal_penyerahan' => 'date',
        ];
    }

    /**

     * Ambil daftar posko transit yang tersedia untuk dipilih.
     * Membaca dari tabel transit_posts jika sudah terisi, dengan fallback ke POSKO_LIST.
     */
    public static function getPoskoTransitList(): array
    {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('transit_posts')) {
                $posts = TransitPost::active()->orderBy('id')->get();
                if ($posts->isNotEmpty()) {
                    $mapped = [];
                    foreach ($posts as $post) {
                        $mapped[$post->name] = [
                            'nama' => $post->name,
                            'alamat' => $post->address,
                            'jam_operasional' => $post->operating_hours,
                            'kontak' => $post->officer_phone,
                            'petugas' => $post->officer_name,
                            'wilayah' => $post->city_or_area,
                        ];
                    }
                    return $mapped;
                }
            }
        } catch (\Throwable) {
            // Gunakan fallback konstanta bila koneksi/tabel belum siap
        }

        return self::POSKO_LIST;
    }

    /**
     * Detail lengkap posko transit berdasarkan lokasi_posko yang dipilih.
     */
    public function getPoskoDetailAttribute(): ?array
    {
        if (!$this->lokasi_posko) {
            return null;
        }

        $list = self::getPoskoTransitList();

        return $list[$this->lokasi_posko] ?? [
            'nama' => $this->lokasi_posko,
            'alamat' => 'Titik Posko Transit PojokBerbagi',
            'jam_operasional' => 'Senin – Sabtu, 08.00 – 16.00 WIB',
            'kontak' => '-',

        ];
    }

    /**
     * Get the donor (user) who posted this donation item.
     */
    public function donor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get distributions for this donation item.
     */
    public function distributions()
    {
        return $this->hasMany(Distribution::class, 'donation_item_id');
    }

    /**
     * Get the latest/active distribution.
     */
    public function latestDistribution()
    {
        return $this->hasOne(Distribution::class, 'donation_item_id')->latestOfMany();
    }

    /**
     * Relasi ke permohonan klaim dari penerima manfaat.
     */
    public function claims()
    {
        return $this->hasMany(ItemClaim::class, 'donation_item_id');
    }

    /**
     * Sisa kuota yang belum dikunci oleh permohonan klaim aktif.
     */
    public function getSisaKuotaAttribute(): int
    {
        return max(0, (int) $this->jumlah - (int) $this->jumlah_dikunci);
    }

    /**
     * Cek apakah barang masih bisa diklaim oleh penerima manfaat.
     */
    public function isClaimable(): bool
    {
        return $this->status === 'tersedia' && $this->sisa_kuota > 0;
    }

    /**
     * Helper to get public URL of the item photo.
     */
    public function getFotoUrlAttribute(): ?string
    {
        if (!$this->foto) {
            return null;
        }

        if (str_starts_with($this->foto, 'http://') || str_starts_with($this->foto, 'https://')) {
            return $this->foto;
        }

        return asset('storage/' . $this->foto);
    }
}