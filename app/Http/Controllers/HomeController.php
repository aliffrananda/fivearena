<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Field;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $fields = Field::where('is_active', true)->get();

        // Tamu -> landing page
        if (!$user) {
            return view('home', compact('fields'));
        }

        // Admin -> dashboard admin
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // Customer -> dashboard / katalog
        Booking::expireOld();

        $pendingCount = $user->bookings()->where('status', 'pending')->count();
        $nextBooking = $user->bookings()->with('field')
            ->where('status', 'confirmed')
            ->whereDate('booking_date', '>=', today())
            ->orderBy('booking_date')->orderBy('start_hour')
            ->first();
        $floorTypes = $fields->pluck('floor_type')->unique()->values();

        return view('dashboard', compact('user', 'fields', 'pendingCount', 'nextBooking', 'floorTypes'));
    }
}
