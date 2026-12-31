<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    protected $table = 'contact_messages';

    public const STATUS_UNREAD = 'unread';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_RESOLVED = 'resolved';

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'subject',
        'message',
        'status',
        'confirmation_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'confirmation_sent_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke pengguna terautentikasi (jika pengirim sedang login).
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Nomor referensi tiket bantuan yang mudah dibaca oleh pengguna.
     */
    public function getReferenceCodeAttribute(): string
    {
        return 'KONTAK-' . str_pad((string) ($this->id ?? 0), 4, '0', STR_PAD_LEFT);
    }
}
