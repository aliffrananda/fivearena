<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\PointTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Aturan poin loyalitas Five Arena:
 *  - Dapat 1 poin setiap Rp 10.000 total bayar (dikali bonus tier) saat booking DIKONFIRMASI.
 *  - 1 poin = potongan Rp 100, maksimal 50% dari total booking.
 *  - Poin yang dipakai dikembalikan kalau booking batal / ditolak / kadaluarsa.
 *  - Tier ditentukan dari total poin seumur hidup (lifetime).
 */
class LoyaltyService
{
    public const EARN_PER_RUPIAH = 10000;
    public const POINT_VALUE = 100;
    public const MAX_DISCOUNT_PERCENT = 50;

    public const TIERS = ['Bronze' => 0, 'Silver' => 500, 'Gold' => 1500];
    public const MULTIPLIER = ['Bronze' => 1.0, 'Silver' => 1.5, 'Gold' => 2.0];

    public static function tier(int $lifetime): string
    {
        $current = 'Bronze';
        foreach (self::TIERS as $name => $min) {
            if ($lifetime >= $min) {
                $current = $name;
            }
        }
        return $current;
    }

    /** Tier berikutnya + sisa poin yang dibutuhkan, atau null kalau sudah Gold. */
    public static function nextTier(int $lifetime): ?array
    {
        foreach (self::TIERS as $name => $min) {
            if ($min > $lifetime) {
                return ['name' => $name, 'target' => $min, 'remaining' => $min - $lifetime];
            }
        }
        return null;
    }

    public static function maxRedeemablePoints(User $user, int $subtotal): int
    {
        $maxDiscount = intdiv($subtotal * self::MAX_DISCOUNT_PERCENT, 100);
        return max(0, min((int) $user->points, intdiv($maxDiscount, self::POINT_VALUE)));
    }

    /** Beri poin saat booking dikonfirmasi admin (hanya sekali). */
    public static function earn(Booking $booking): void
    {
        if ($booking->points_earned > 0) {
            return;
        }

        DB::transaction(function () use ($booking) {
            $user = User::lockForUpdate()->find($booking->user_id);
            $multiplier = self::MULTIPLIER[self::tier((int) $user->lifetime_points)];
            $points = (int) floor(($booking->total_price / self::EARN_PER_RUPIAH) * $multiplier);

            if ($points <= 0) {
                return;
            }

            $user->points += $points;
            $user->lifetime_points += $points;
            $user->save();

            $booking->update(['points_earned' => $points]);

            PointTransaction::create([
                'user_id' => $user->id,
                'booking_id' => $booking->id,
                'type' => 'earn',
                'points' => $points,
                'description' => "Booking {$booking->code} dikonfirmasi",
            ]);
        });
    }

    /** Kembalikan poin terpakai & tarik poin yang sudah diberikan (dipanggil saat batal/tolak/expire). */
    public static function release(Booking $booking): void
    {
        DB::transaction(function () use ($booking) {
            $booking->refresh();
            $user = User::lockForUpdate()->find($booking->user_id);

            if ($booking->points_used > 0 && !$booking->points_refunded) {
                $user->points += $booking->points_used;
                PointTransaction::create([
                    'user_id' => $user->id,
                    'booking_id' => $booking->id,
                    'type' => 'refund',
                    'points' => $booking->points_used,
                    'description' => "Poin dikembalikan: booking {$booking->code} {$booking->statusLabel()}",
                ]);
                $booking->points_refunded = true;
            }

            if ($booking->points_earned > 0) {
                $revoke = min($booking->points_earned, (int) $user->points);
                $user->points -= $revoke;
                $user->lifetime_points = max(0, $user->lifetime_points - $booking->points_earned);
                PointTransaction::create([
                    'user_id' => $user->id,
                    'booking_id' => $booking->id,
                    'type' => 'revoke',
                    'points' => -$revoke,
                    'description' => "Poin ditarik: booking {$booking->code} {$booking->statusLabel()}",
                ]);
                $booking->points_earned = 0;
            }

            $user->save();
            $booking->save();
        });
    }
}
