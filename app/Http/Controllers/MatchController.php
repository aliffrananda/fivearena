<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\MatchRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MatchController extends Controller
{
    /** Daftar jadwal yang sedang mencari lawan. */
    public function index(Request $request)
    {
        Booking::expireOld();

        $matches = Booking::with(['user', 'field'])
            ->where('is_open_match', true)
            ->where('status', 'confirmed')
            ->whereNull('opponent_id')
            ->whereDate('booking_date', '>=', today())
            ->where('user_id', '!=', $request->user()->id)
            ->orderBy('booking_date')->orderBy('start_hour')
            ->paginate(10);

        $uid = $request->user()->id;
        $myRequests = MatchRequest::where('user_id', $uid)->pluck('status', 'booking_id');

        // Tantangan yang pernah saya kirim (lengkap dengan status diterima / ditolak)
        $myChallenges = MatchRequest::with(['booking.field', 'booking.user'])
            ->where('user_id', $uid)->latest()->get();

        // Jadwal saya sendiri yang sedang mencari lawan
        $myMatches = Booking::with(['field', 'opponent'])
            ->withCount(['matchRequests as pending_count' => fn ($q) => $q->where('status', 'pending')])
            ->where('user_id', $uid)
            ->where('is_open_match', true)
            ->whereIn('status', ['pending', 'verifying', 'confirmed'])
            ->whereDate('booking_date', '>=', today())
            ->orderBy('booking_date')->orderBy('start_hour')->get();

        return view('match.index', compact('matches', 'myRequests', 'myChallenges', 'myMatches'));
    }

    /** Ajukan tantangan ke tim yang mencari lawan. */
    public function challenge(Request $request, Booking $booking)
    {
        abort_unless($booking->isOpenForOpponent(), 404);

        if ($booking->user_id === $request->user()->id) {
            return back()->withErrors(['team_name' => 'Kamu tidak bisa menantang booking sendiri.']);
        }

        $data = $request->validate([
            'team_name' => 'required|string|max:60',
            'message' => 'nullable|string|max:255',
        ]);

        if (MatchRequest::where('booking_id', $booking->id)->where('user_id', $request->user()->id)->exists()) {
            return back()->withErrors(['team_name' => 'Kamu sudah mengajukan tantangan untuk jadwal ini.']);
        }

        MatchRequest::create($data + [
            'booking_id' => $booking->id,
            'user_id' => $request->user()->id,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Tantangan terkirim! Tunggu konfirmasi dari tuan rumah.');
    }

    /** Tuan rumah menerima tantangan. */
    public function accept(Request $request, MatchRequest $matchRequest)
    {
        $booking = $matchRequest->booking;
        abort_unless($booking->user_id === $request->user()->id, 403);

        if ($booking->opponent_id) {
            return back()->withErrors(['match' => 'Lawan sudah ditentukan.']);
        }

        DB::transaction(function () use ($matchRequest, $booking) {
            $matchRequest->update(['status' => 'accepted']);
            $booking->update([
                'opponent_id' => $matchRequest->user_id,
                'opponent_team' => $matchRequest->team_name,
            ]);
            // tantangan lain otomatis ditolak
            MatchRequest::where('booking_id', $booking->id)
                ->where('id', '!=', $matchRequest->id)
                ->where('status', 'pending')
                ->update(['status' => 'rejected']);
        });

        return back()->with('success', "Lawan ditetapkan: {$matchRequest->team_name}. Selamat bertanding!");
    }

    public function reject(Request $request, MatchRequest $matchRequest)
    {
        abort_unless($matchRequest->booking->user_id === $request->user()->id, 403);
        $matchRequest->update(['status' => 'rejected']);
        return back()->with('success', 'Tantangan ditolak.');
    }
}
