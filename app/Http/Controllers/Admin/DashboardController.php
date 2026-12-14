<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Field;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        Booking::expireOld();

        $stats = [
            'today' => Booking::whereDate('booking_date', today())->where('status', 'confirmed')->count(),
            'verifying' => Booking::where('status', 'verifying')->count(),
            'revenue_month' => Booking::where('status', 'confirmed')
                ->whereMonth('booking_date', now()->month)->whereYear('booking_date', now()->year)->sum('total_price'),
            'customers' => User::where('role', 'customer')->count(),
        ];

        $todayBookings = Booking::with(['user', 'field'])
            ->whereDate('booking_date', today())->where('status', 'confirmed')
            ->orderBy('start_hour')->get();

        $topFields = Field::withCount(['bookings as confirmed_count' => fn ($q) => $q->where('status', 'confirmed')])
            ->orderByDesc('confirmed_count')->get();

        return view('admin.dashboard', compact('stats', 'todayBookings', 'topFields'));
    }
}
