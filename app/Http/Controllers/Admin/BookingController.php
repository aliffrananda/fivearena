<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\LoyaltyService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        Booking::expireOld();

        $bookings = Booking::with(['user', 'field', 'addons', 'opponent'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->date, fn ($q, $d) => $q->whereDate('booking_date', $d))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function confirm(Booking $booking)
    {
        if ($booking->status !== 'verifying') {
            return back()->withErrors(['status' => 'Hanya booking berstatus "Menunggu Verifikasi" yang bisa dikonfirmasi.']);
        }
        $booking->update(['status' => 'confirmed']);
        LoyaltyService::earn($booking); // beri poin loyalitas ke customer

        return back()->with('success', "Booking {$booking->code} dikonfirmasi.");
    }

    public function reject(Request $request, Booking $booking)
    {
        if ($booking->status !== 'verifying') {
            return back()->withErrors(['status' => 'Hanya booking berstatus "Menunggu Verifikasi" yang bisa ditolak.']);
        }
        $booking->update([
            'status' => 'rejected',
            'admin_note' => $request->input('admin_note') ?: 'Pembayaran tidak valid.',
        ]);
        LoyaltyService::release($booking); // poin terpakai dikembalikan

        return back()->with('success', "Booking {$booking->code} ditolak.");
    }
}
