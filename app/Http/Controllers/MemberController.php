<?php

namespace App\Http\Controllers;

use App\Services\LoyaltyService;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $tier = LoyaltyService::tier((int) $user->lifetime_points);
        $next = LoyaltyService::nextTier((int) $user->lifetime_points);
        $multiplier = LoyaltyService::MULTIPLIER[$tier];
        $transactions = $user->pointTransactions()->latest()->paginate(15);

        return view('member.index', compact('user', 'tier', 'next', 'multiplier', 'transactions'));
    }
}
