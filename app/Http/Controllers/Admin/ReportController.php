<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());

        $bookings = Booking::with(['user', 'field'])
            ->where('status', 'confirmed')
            ->whereBetween('booking_date', [$from, $to])
            ->orderBy('booking_date')->orderBy('start_hour')->get();

        $total = $bookings->sum('total_price');
        $perField = $bookings->groupBy('field.name')->map(fn ($g) => [
            'count' => $g->count(),
            'revenue' => $g->sum('total_price'),
        ]);

        return view('admin.report', compact('bookings', 'total', 'perField', 'from', 'to'));
    }
}
