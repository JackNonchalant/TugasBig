<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransitPost extends Model
{
    use HasFactory;

    protected $table = 'transit_posts';

    protected $fillable = [
        'name',
        'address',
        'city_or_area',
        'latitude',
        'longitude',
        'operating_hours',
        'officer_name',
        'officer_phone',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Scope hanya posko transit yang berstatus aktif.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Tautan langsung ke WhatsApp petugas posko.
     */
    public function getWhatsappUrlAttribute(): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->officer_phone);
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        return 'https://wa.me/' . $digits;
    }

    /**
     * Tautan panggilan telepon langsung ke petugas posko.
     */
    public function getTelUrlAttribute(): string
    {
        $clean = preg_replace('/[^0-9+]/', '', (string) $this->officer_phone);

        return 'tel:' . $clean;
    }

    /**
     * Tautan rute eksternal ke Google Maps berdasarkan koordinat posko.
     */
    public function getGoogleMapsUrlAttribute(): string
    {
        return sprintf(
            'https://www.google.com/maps/search/?api=1&query=%s,%s',
            $this->latitude,
            $this->longitude
        );
    }

    /**
     * Representasi array terstruktur untuk JSON peta interaktif Leaflet.
     */
    public function toMapPayload(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'address' => $this->address,
            'city_or_area' => $this->city_or_area,
            'latitude' => (float) $this->latitude,
            'longitude' => (float) $this->longitude,
            'operating_hours' => $this->operating_hours,
            'officer_name' => $this->officer_name,
            'officer_phone' => $this->officer_phone,
            'whatsapp_url' => $this->whatsapp_url,
            'tel_url' => $this->tel_url,
            'google_maps_url' => $this->google_maps_url,
        ];
    }
}
