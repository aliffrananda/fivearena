<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingAddon;
use App\Models\BookingParticipant;
use App\Models\MatchRequest;
use App\Models\PointTransaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CleanDemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException('Demo data cleanup is disabled in production.');
        }

        DB::transaction(function (): void {
            $userIds = User::where('email', 'like', DemoDataSeeder::EMAIL_PATTERN)->pluck('id');
            if ($userIds->isEmpty()) {
                if ($this->command) {
                    $this->command->info('No tagged Five Arena demo users found; nothing was removed.');
                }

                return;
            }

            $bookingIds = Booking::whereIn('user_id', $userIds)->pluck('id');
            $outsideReferences = Booking::whereIn('opponent_id', $userIds)
                ->whereNotIn('user_id', $userIds)
                ->count()
                + BookingParticipant::whereIn('user_id', $userIds)
                    ->whereNotIn('booking_id', $bookingIds)
                    ->count()
                + MatchRequest::whereIn('user_id', $userIds)
                    ->whereNotIn('booking_id', $bookingIds)
                    ->count()
                + PointTransaction::whereIn('user_id', $userIds)
                    ->whereNotNull('booking_id')
                    ->whereNotIn('booking_id', $bookingIds)
                    ->count();

            if ($outsideReferences > 0) {
                throw new RuntimeException(
                    'Cleanup stopped because tagged demo users are referenced by non-demo bookings. '
                    .'Remove or reassign those references before retrying.'
                );
            }

            $counts = [
                'users' => $userIds->count(),
                'bookings' => $bookingIds->count(),
                'point_transactions' => PointTransaction::whereIn('user_id', $userIds)
                    ->orWhereIn('booking_id', $bookingIds)->count(),
                'booking_addons' => BookingAddon::whereIn('booking_id', $bookingIds)->count(),
                'booking_participants' => BookingParticipant::whereIn('booking_id', $bookingIds)
                    ->orWhereIn('user_id', $userIds)->count(),
                'match_requests' => MatchRequest::whereIn('booking_id', $bookingIds)
                    ->orWhereIn('user_id', $userIds)->count(),
            ];

            User::whereIn('id', $userIds)->delete();

            if ($this->command) {
                $this->command->info('Demo data removed: '.collect($counts)
                    ->map(fn (int $count, string $entity): string => "{$entity}={$count}")
                    ->implode(', '));
                $this->command->info('Existing fields and add-ons were left unchanged.');
            }
        });
    }
}
