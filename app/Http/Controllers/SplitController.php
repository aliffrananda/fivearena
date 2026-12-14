<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingParticipant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SplitController extends Controller
{
    private function findBooking(string $code): Booking
    {
        Booking::expireOld();
        return Booking::with(['user', 'field', 'participants.user'])
            ->where('split_code', $code)->firstOrFail();
    }

    /** Halaman undangan patungan (dibuka lewat link yang dibagikan host). */
    public function show(Request $request, string $code)
    {
        $booking = $this->findBooking($code);
        $isHost = $booking->user_id === $request->user()->id;
        $joined = $booking->participants->contains('user_id', $request->user()->id);

        return view('split.show', compact('booking', 'isHost', 'joined'));
    }

    public function join(Request $request, string $code)
    {
        $booking = $this->findBooking($code);
        $user = $request->user();

        if ($booking->user_id === $user->id) {
            return back()->withErrors(['join' => 'Kamu adalah pembuat booking ini.']);
        }
        if (!$booking->isJoinable()) {
            return back()->withErrors(['join' => 'Patungan ini sudah tidak aktif.']);
        }

        $result = DB::transaction(function () use ($booking, $user) {
            Booking::whereKey($booking->id)->lockForUpdate()->first();

            if ($booking->participants()->where('user_id', $user->id)->exists()) {
                return 'already';
            }
            if ($booking->participants()->count() >= $booking->split_count - 1) {
                return 'full';
            }

            $booking->participants()->create([
                'user_id' => $user->id,
                'share_amount' => $booking->shareAmount(),
            ]);
            return 'ok';
        });

        return match ($result) {
            'already' => back()->withErrors(['join' => 'Kamu sudah bergabung.']),
            'full' => back()->withErrors(['join' => 'Maaf, slot patungan sudah penuh.']),
            default => back()->with('success', 'Berhasil bergabung! Bayar iuran kamu ke pembuat booking.'),
        };
    }

    /** Host menandai iuran peserta lunas / belum. */
    public function togglePaid(Request $request, BookingParticipant $participant)
    {
        abort_unless($participant->booking->user_id === $request->user()->id, 403);
        $participant->update(['is_paid' => !$participant->is_paid]);
        return back()->with('success', 'Status iuran diperbarui.');
    }
}
