<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ItemClaim extends Model
{
    use HasFactory;

    protected $table = 'item_claims';

    public const STATUS_MENUNGGU = 'Menunggu Verifikasi Permohonan';
    public const STATUS_DISETUJUI = 'Disetujui';
    public const STATUS_DITOLAK = 'Ditolak';

    public const STATUSES = [
        self::STATUS_MENUNGGU,
        self::STATUS_DISETUJUI,
        self::STATUS_DITOLAK,
    ];

    public const MAX_CATATAN_LENGTH = 500;

    protected $fillable = [
        'nomor_permohonan',
        'donation_item_id',
        'beneficiary_id',
        'jumlah_diklaim',
        'dokumen_bukti',
        'dokumen_nama_asli',
        'catatan_kebutuhan',
        'status',
        'verified_by',
        'verified_at',
        'catatan_verifikasi',
        'distribution_id',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_diklaim' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    /**
     * Membuat nomor permohonan klaim unik (contoh: KLM-20261231-A7K2M9).
     */
    public static function generateNomorPermohonan(): string
    {
        $prefix = 'KLM-' . now()->format('Ymd') . '-';

        do {
            $nomor = $prefix . Str::upper(Str::random(6));
        } while (self::where('nomor_permohonan', $nomor)->exists());

        return $nomor;
    }

    public function donationItem()
    {
        return $this->belongsTo(DonationItem::class, 'donation_item_id');
    }

    public function beneficiary()
    {
        return $this->belongsTo(User::class, 'beneficiary_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function distribution()
    {
        return $this->belongsTo(Distribution::class, 'distribution_id');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_DISETUJUI;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_DITOLAK;
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => ['color' => 'amber', 'icon' => 'clock'],
            self::STATUS_DISETUJUI => ['color' => 'emerald', 'icon' => 'check'],
            self::STATUS_DITOLAK => ['color' => 'rose', 'icon' => 'x'],
            default => ['color' => 'slate', 'icon' => 'info'],
        };
    }
}