<?php

namespace App\Http\Controllers;

use App\Models\Addon;
use App\Models\Booking;
use App\Models\BookingParticipant;
use App\Models\Field;
use App\Models\PointTransaction;
use App\Models\User;
use App\Services\LoyaltyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function create(Request $request, Field $field)
    {
        abort_unless($field->is_active, 404);

        $date = $request->query('date', now()->toDateString());
        if ($date < now()->toDateString()) {
            $date = now()->toDateString();
        }

        $booked = $field->bookedHours($date);
        $nowHour = (int) now()->format('G');
        $isToday = $date === now()->toDateString();
        $addons = Addon::where('is_active', true)->orderBy('name')->get();
        $userPoints = (int) $request->user()->points;

        return view('booking.create', compact('field', 'date', 'booked', 'nowHour', 'isToday', 'addons', 'userPoints'));
    }

    public function store(Request $request, Field $field)
    {
        $data = $request->validate([
            'booking_date' => 'required|date|after_or_equal:today',
            'start_hour' => 'required|integer|min:' . Field::OPEN_HOUR . '|max:' . (Field::CLOSE_HOUR - 1),
            'duration' => 'required|integer|min:1|max:4',
            'addons' => 'nullable|array',
            'addons.*' => 'nullable|integer|min:0|max:20',
            'use_points' => 'nullable|integer|min:0',
            'split_count' => 'nullable|integer|min:2|max:10',
            'team_name' => 'nullable|string|max:60',
            'match_note' => 'nullable|string|max:255',
        ], [
            'start_hour.required' => 'Pilih jam mulai terlebih dahulu.',
        ]);

        $start = (int) $data['start_hour'];
        $end = $start + (int) $data['duration'];
        $isOpenMatch = $request->boolean('is_open_match');

        if ($end > Field::CLOSE_HOUR) {
            return back()->withInput()->withErrors(['duration' => 'Durasi melebihi jam operasional (tutup 24:00).']);
        }
        if ($data['booking_date'] === now()->toDateString() && $start <= (int) now()->format('G')) {
            return back()->withInput()->withErrors(['start_hour' => 'Jam tersebut sudah lewat.']);
        }
        if ($isOpenMatch && empty($data['team_name'])) {
            return back()->withInput()->withErrors(['team_name' => 'Isi nama tim kamu kalau ingin cari lawan.']);
        }

        Booking::expireOld();

        // Transaksi + lock = anti double booking & anti double-spend poin
        $booking = DB::transaction(function () use ($field, $data, $start, $end, $request, $isOpenMatch) {
            $conflict = Booking::where('field_id', $field->id)
                ->whereDate('booking_date', $data['booking_date'])
                ->active()
                ->where('start_hour', '<', $end)
                ->where('end_hour', '>', $start)
                ->lockForUpdate()
                ->exists();

            if ($conflict) {
                return null;
            }

            $user = User::lockForUpdate()->find($request->user()->id);

            // --- Sewa tambahan ---
            $lines = [];
            $addonsTotal = 0;
            foreach (Addon::where('is_active', true)->get() as $addon) {
                $qty = min((int) ($data['addons'][$addon->id] ?? 0), $addon->max_qty);
                if ($qty > 0) {
                    $lines[] = [
                        'addon_id' => $addon->id,
                        'name' => $addon->name,
                        'price' => $addon->price,
                        'qty' => $qty,
                        'subtotal' => $qty * $addon->price,
                    ];
                    $addonsTotal += $qty * $addon->price;
                }
            }

            // --- Harga & poin ---
            $fieldPrice = $field->priceFor($start, $end);
            $subtotal = $fieldPrice + $addonsTotal;
            $usePoints = min((int) ($data['use_points'] ?? 0), LoyaltyService::maxRedeemablePoints($user, $subtotal));
            $discount = $usePoints * LoyaltyService::POINT_VALUE;

            $splitCount = $data['split_count'] ?? null;

            $booking = Booking::create([
                'code' => 'FA-' . strtoupper(Str::random(6)),
                'user_id' => $user->id,
                'field_id' => $field->id,
                'booking_date' => $data['booking_date'],
                'start_hour' => $start,
                'end_hour' => $end,
                'field_price' => $fieldPrice,
                'addons_total' => $addonsTotal,
                'discount' => $discount,
                'total_price' => $subtotal - $discount,
                'points_used' => $usePoints,
                'status' => 'pending',
                'is_open_match' => $isOpenMatch,
                'team_name' => $isOpenMatch ? $data['team_name'] : null,
                'match_note' => $isOpenMatch ? ($data['match_note'] ?? null) : null,
                'split_count' => $splitCount,
                'split_code' => $splitCount ? Str::lower(Str::random(8)) : null,
            ]);

            foreach ($lines as $line) {
                $booking->addons()->create($line);
            }

            if ($usePoints > 0) {
                $user->decrement('points', $usePoints);
                PointTransaction::create([
                    'user_id' => $user->id,
                    'booking_id' => $booking->id,
                    'type' => 'redeem',
                    'points' => -$usePoints,
                    'description' => "Dipakai untuk booking {$booking->code}",
                ]);
            }

            return $booking;
        });

        if (!$booking) {
            return back()->withInput()->withErrors(['start_hour' => 'Maaf, slot tersebut baru saja dipesan orang lain.']);
        }

        return redirect()->route('booking.show', $booking)
            ->with('success', 'Booking dibuat! Silakan upload bukti pembayaran dalam ' . Booking::EXPIRE_MINUTES . ' menit.');
    }

    public function index(Request $request)
    {
        Booking::expireOld();
        $bookings = $request->user()->bookings()->with('field')->latest()->paginate(10);
        $joined = BookingParticipant::with(['booking.field', 'booking.user'])
            ->where('user_id', $request->user()->id)->latest()->get();

        return view('booking.index', compact('bookings', 'joined'));
    }

    public function show(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        Booking::expireOld();
        $booking->refresh()->load(['field', 'addons', 'participants.user', 'matchRequests.user', 'opponent']);
        return view('booking.show', compact('booking'));
    }

    public function pay(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        Booking::expireOld();
        $booking->refresh();

        if ($booking->status !== 'pending') {
            return back()->withErrors(['payment_proof' => 'Booking ini tidak bisa dibayar (status: ' . $booking->statusLabel() . ').']);
        }

        $request->validate(['payment_proof' => 'required|image|max:2048']);

        $path = $request->file('payment_proof')->store('payments', 'public');
        $booking->update(['payment_proof' => $path, 'status' => 'verifying']);

        return back()->with('success', 'Bukti pembayaran terkirim, menunggu verifikasi admin.');
    }

    public function cancel(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if (!in_array($booking->status, ['pending', 'verifying', 'confirmed'])) {
            return back()->withErrors(['cancel' => 'Booking tidak bisa dibatalkan.']);
        }

        // Aturan: minimal H-1 sebelum tanggal main
        if ($booking->booking_date->lte(now()->startOfDay())) {
            return back()->withErrors(['cancel' => 'Pembatalan hanya bisa dilakukan maksimal H-1.']);
        }

        $booking->update(['status' => 'cancelled']);
        LoyaltyService::release($booking); // poin terpakai dikembalikan, poin hadiah ditarik

        return redirect()->route('booking.index')->with('success', 'Booking dibatalkan.');
    }
}
