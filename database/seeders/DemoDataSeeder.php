<?php

namespace Database\Seeders;

use App\Models\Addon;
use App\Models\Booking;
use App\Models\BookingAddon;
use App\Models\BookingParticipant;
use App\Models\Field;
use App\Models\MatchRequest;
use App\Models\PointTransaction;
use App\Models\User;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DemoDataSeeder extends Seeder
{
    public const EMAIL_PATTERN = 'fivearena-demo-%@example.com';

    private const CUSTOMER_COUNT = 40;

    private const BOOKING_COUNT = 120;

    private const PASSWORD = 'Password123!';

    public function run(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException('Demo data seeding is disabled in production.');
        }

        $fields = Field::where('is_active', true)->orderBy('id')->get();
        if ($fields->isEmpty()) {
            throw new RuntimeException('Seed the base catalog first; no active fields were found.');
        }

        $addons = Addon::where('is_active', true)->orderBy('id')->get();
        $faker = Factory::create('id_ID');
        $faker->seed(20261213);
        $stats = [
            'users' => 0,
            'bookings' => 0,
            'point_transactions' => 0,
            'booking_addons' => 0,
            'booking_participants' => 0,
            'match_requests' => 0,
        ];

        DB::transaction(function () use ($fields, $addons, $faker, &$stats): void {
            $users = collect();
            $pointBalances = [620, 0, 260, 700, 1700, 2500];

            for ($index = 1; $index <= self::CUSTOMER_COUNT; $index++) {
                $balance = $pointBalances[($index - 1) % count($pointBalances)];
                $email = sprintf('fivearena-demo-%02d@example.com', $index);
                $user = User::firstOrCreate(
                    ['email' => $email],
                    [
                        'name' => $faker->name(),
                        'password' => self::PASSWORD,
                        'role' => 'customer',
                        'phone' => sprintf('08%09d', $faker->numberBetween(100000000, 999999999)),
                        'points' => $balance,
                        'lifetime_points' => $balance,
                        'email_verified_at' => now(),
                    ]
                );

                if ($user->wasRecentlyCreated) {
                    $stats['users']++;
                }

                $users->put($index - 1, $user);

                if ($balance > 0) {
                    $transaction = PointTransaction::firstOrCreate([
                        'user_id' => $user->id,
                        'booking_id' => null,
                        'type' => 'earn',
                        'points' => $balance,
                        'description' => 'Saldo poin awal demo Five Arena',
                    ]);

                    if ($transaction->wasRecentlyCreated) {
                        $stats['point_transactions']++;
                    }
                }
            }

            $bookings = collect();
            $teamNames = [
                'Garuda United',
                'Sudirman FC',
                'Kampung Kickers',
                'Bintang Selatan',
                'Five Amigos',
                'Rajawali Muda',
                'Tiki Taka Depok',
                'Jersey Biru',
            ];
            $matchNotes = [
                'Level menengah, main santai setelah jam kerja.',
                'Mencari sparring yang seimbang dan sportif.',
                'Tim rutin latihan akhir pekan, terbuka untuk semua level.',
                'Main serius tapi tetap santai; bola sudah kami siapkan.',
            ];

            for ($index = 0; $index < self::BOOKING_COUNT; $index++) {
                $userIndex = $this->userIndexForBooking($index);
                $user = $users->get($userIndex);
                $field = $fields->get($index % $fields->count());
                $status = $this->statusFor($index);
                $startHour = 8 + ($index % 16);
                $duration = min(1 + ($index % 4), Field::CLOSE_HOUR - $startHour);
                $endHour = $startHour + $duration;
                $bookingDate = $this->bookingDateFor($index);
                $fieldPrice = $field->priceFor($startHour, $endHour);
                $addon = $addons->isNotEmpty() && $index % 3 === 0
                    ? $addons->get($index % $addons->count())
                    : null;
                $addonQty = $addon ? min($addon->max_qty, 1 + ($index % 3)) : 0;
                $addonTotal = $addonQty > 0 ? $addonQty * $addon->price : 0;
                $isOpenMatch = $index >= 68 && $index <= 83;
                $splitCount = $index % 7 === 0 ? 2 + ($index % 4) : null;
                $createdAt = $this->createdAtFor($status, $index, $bookingDate);
                $teamName = $isOpenMatch
                    ? $teamNames[$index % count($teamNames)]
                    : null;

                $booking = Booking::firstOrCreate(
                    ['code' => sprintf('FA-DEMO-%04d', $index + 1)],
                    [
                        'user_id' => $user->id,
                        'field_id' => $field->id,
                        'booking_date' => $bookingDate,
                        'start_hour' => $startHour,
                        'end_hour' => $endHour,
                        'field_price' => $fieldPrice,
                        'addons_total' => $addonTotal,
                        'discount' => 0,
                        'total_price' => $fieldPrice + $addonTotal,
                        'points_used' => 0,
                        'points_earned' => 0,
                        'points_refunded' => false,
                        'status' => $status,
                        'payment_proof' => null,
                        'admin_note' => $status === 'rejected'
                            ? 'Pembayaran belum dapat diverifikasi; silakan kirim ulang bukti yang jelas.'
                            : null,
                        'is_open_match' => $isOpenMatch,
                        'team_name' => $teamName,
                        'match_note' => $isOpenMatch
                            ? $matchNotes[$index % count($matchNotes)]
                            : null,
                        'opponent_id' => null,
                        'opponent_team' => null,
                        'split_count' => $splitCount,
                        'split_code' => $splitCount
                            ? sprintf('dm-%06d', $index + 1)
                            : null,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]
                );

                if ($booking->wasRecentlyCreated) {
                    $stats['bookings']++;
                }

                $bookings->put($index, $booking);

                if ($addonQty > 0) {
                    $bookingAddon = BookingAddon::firstOrCreate(
                        [
                            'booking_id' => $booking->id,
                            'addon_id' => $addon->id,
                        ],
                        [
                            'name' => $addon->name,
                            'price' => $addon->price,
                            'qty' => $addonQty,
                            'subtotal' => $addonTotal,
                        ]
                    );

                    if ($bookingAddon->wasRecentlyCreated) {
                        $stats['booking_addons']++;
                    }
                }

                if ($splitCount) {
                    $participantCount = $index % 3 === 0
                        ? $splitCount - 1
                        : max(0, $splitCount - 2);

                    for ($participantIndex = 0; $participantIndex < $participantCount; $participantIndex++) {
                        $guestIndex = 1 + (($index + $participantIndex) % (self::CUSTOMER_COUNT - 1));
                        if ($guestIndex === $userIndex) {
                            $guestIndex = 1 + ($guestIndex % (self::CUSTOMER_COUNT - 1));
                        }
                        $participantUser = $users->get($guestIndex);
                        $participant = BookingParticipant::firstOrCreate(
                            [
                                'booking_id' => $booking->id,
                                'user_id' => $participantUser->id,
                            ],
                            [
                                'share_amount' => (int) ceil($booking->total_price / $splitCount),
                                'is_paid' => ($index + $participantIndex) % 2 === 0,
                            ]
                        );

                        if ($participant->wasRecentlyCreated) {
                            $stats['booking_participants']++;
                        }
                    }
                }
            }

            $requestSeeds = [
                [68, 'pending', 4],
                [69, 'accepted', 5],
                [70, 'rejected', 6],
                [71, 'pending', 7],
                [73, 'accepted', 8],
                [75, 'pending', 9],
            ];

            foreach ($requestSeeds as [$bookingIndex, $status, $requesterOffset]) {
                $booking = $bookings->get($bookingIndex);
                $ownerIndex = $this->userIndexForBooking($bookingIndex);
                $requesterIndex = 1 + (($bookingIndex + $requesterOffset) % (self::CUSTOMER_COUNT - 1));
                if ($requesterIndex === $ownerIndex) {
                    $requesterIndex = 1 + ($requesterIndex % (self::CUSTOMER_COUNT - 1));
                }
                $requester = $users->get($requesterIndex);
                $requestTeam = $teamNames[($bookingIndex + 3) % count($teamNames)];
                $matchRequest = MatchRequest::firstOrCreate(
                    [
                        'booking_id' => $booking->id,
                        'user_id' => $requester->id,
                    ],
                    [
                        'team_name' => $requestTeam,
                        'message' => $status === 'pending'
                            ? 'Kami tersedia di jadwal tersebut. Siap untuk sparring?'
                            : 'Terima kasih, kami tertarik dengan jadwal ini.',
                        'status' => $status,
                    ]
                );

                if ($matchRequest->wasRecentlyCreated) {
                    $stats['match_requests']++;
                }

                if ($status === 'accepted' && ! $booking->opponent_id) {
                    $booking->update([
                        'opponent_id' => $requester->id,
                        'opponent_team' => $requestTeam,
                    ]);
                }
            }
        });

        if ($this->command) {
            $this->command->info('Demo data created: '.collect($stats)
                ->map(fn (int $count, string $entity): string => "{$entity}={$count}")
                ->implode(', '));
            $this->command->info('Reused existing active fields and add-ons; no catalog records were created.');
            $this->command->info('Demo login: fivearena-demo-01@example.com / '.self::PASSWORD);
        }
    }

    private function statusFor(int $index): string
    {
        return match (true) {
            $index < 16 => 'cancelled',
            $index < 30 => 'expired',
            $index < 42 => 'rejected',
            $index < 88 => 'confirmed',
            $index < 102 => 'pending',
            $index < 114 => 'verifying',
            default => 'confirmed',
        };
    }

    private function userIndexForBooking(int $index): int
    {
        if (
            $index < 35
            || ($index >= 42 && $index < 68 && $index % 5 === 2)
            || ($index >= 88 && $index < 102 && $index % 4 === 0)
        ) {
            return 0;
        }

        return 1 + (($index - 35) % (self::CUSTOMER_COUNT - 1));
    }

    private function bookingDateFor(int $index): string
    {
        return today()->addDays($index - 57)->toDateString();
    }

    private function createdAtFor(string $status, int $index, string $bookingDate): Carbon
    {
        return match ($status) {
            'pending' => now()->subMinutes(20),
            'verifying' => now()->subHours(4),
            default => Carbon::parse($bookingDate)->lte(today())
                ? Carbon::parse($bookingDate)->subDays(7)->setTime(14, 0)
                : now()->subDays(1 + ($index % 10)),
        };
    }
}
