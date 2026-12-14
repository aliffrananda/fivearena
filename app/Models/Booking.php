<?php

namespace App\Models;

use App\Services\LoyaltyService;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    public const ACTIVE = ['pending', 'verifying', 'confirmed'];
    public const EXPIRE_MINUTES = 60;

    protected $guarded = [];

    protected $casts = [
        'booking_date' => 'date',
        'is_open_match' => 'boolean',
        'points_refunded' => 'boolean',
    ];

    // ---------- Relasi ----------
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function field()
    {
        return $this->belongsTo(Field::class);
    }

    public function opponent()
    {
        return $this->belongsTo(User::class, 'opponent_id');
    }

    public function addons()
    {
        return $this->hasMany(BookingAddon::class);
    }

    public function participants()
    {
        return $this->hasMany(BookingParticipant::class);
    }

    public function matchRequests()
    {
        return $this->hasMany(MatchRequest::class);
    }

    public function scopeActive($q)
    {
        return $q->whereIn('status', self::ACTIVE);
    }

    // ---------- Auto-expire ----------
    /** Booking yang belum dibayar lewat batas waktu otomatis kadaluarsa (poin dikembalikan). */
    public static function expireOld(): void
    {
        $expired = static::where('status', 'pending')
            ->where('created_at', '<', now()->subMinutes(self::EXPIRE_MINUTES))
            ->get();

        foreach ($expired as $b) {
            $b->update(['status' => 'expired']);
            LoyaltyService::release($b);
        }
    }

    public function expiresAt()
    {
        return $this->created_at->copy()->addMinutes(self::EXPIRE_MINUTES);
    }

    // ---------- Patungan ----------
    public function shareAmount(): ?int
    {
        return $this->split_count ? (int) ceil($this->total_price / $this->split_count) : null;
    }

    public function isJoinable(): bool
    {
        return $this->split_count
            && in_array($this->status, self::ACTIVE)
            && $this->booking_date->gte(today());
    }

    public function slotsLeft(): int
    {
        return max(0, ($this->split_count ?? 0) - 1 - $this->participants()->count());
    }

    // ---------- Cari lawan ----------
    public function isOpenForOpponent(): bool
    {
        return $this->is_open_match
            && $this->status === 'confirmed'
            && !$this->opponent_id
            && $this->booking_date->gte(today());
    }

    // ---------- Label ----------
    public function timeLabel(): string
    {
        return sprintf('%02d:00 - %02d:00', $this->start_hour, $this->end_hour);
    }

    public function statusLabel(): string
    {
        return [
            'pending' => 'Menunggu Pembayaran',
            'verifying' => 'Menunggu Verifikasi',
            'confirmed' => 'Dikonfirmasi',
            'rejected' => 'Ditolak',
            'cancelled' => 'Dibatalkan',
            'expired' => 'Kadaluarsa',
        ][$this->status] ?? $this->status;
    }

    public function statusColor(): string
    {
        return [
            'pending' => 'bg-yellow-100 text-yellow-800',
            'verifying' => 'bg-blue-100 text-blue-800',
            'confirmed' => 'bg-green-100 text-green-800',
            'rejected' => 'bg-red-100 text-red-800',
            'cancelled' => 'bg-gray-200 text-gray-700',
            'expired' => 'bg-gray-200 text-gray-700',
        ][$this->status] ?? 'bg-gray-100';
    }
}
