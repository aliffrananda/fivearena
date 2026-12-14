<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    public const OPEN_HOUR = 8;
    public const CLOSE_HOUR = 24;
    public const PEAK_START = 17;

    protected $fillable = ['name', 'floor_type', 'price_per_hour', 'peak_price_per_hour', 'description', 'image', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /** Hitung total harga, jam >= 17:00 pakai harga peak. */
    public function priceFor(int $start, int $end): int
    {
        $total = 0;
        for ($h = $start; $h < $end; $h++) {
            $total += $h >= self::PEAK_START ? $this->peak_price_per_hour : $this->price_per_hour;
        }
        return $total;
    }

    /** Daftar jam (start) yang sudah terisi pada tanggal tertentu. */
    public function bookedHours(string $date): array
    {
        Booking::expireOld();

        $hours = [];
        $rows = $this->bookings()->whereDate('booking_date', $date)->active()->get();
        foreach ($rows as $b) {
            for ($h = $b->start_hour; $h < $b->end_hour; $h++) {
                $hours[] = $h;
            }
        }
        return $hours;
    }
}
