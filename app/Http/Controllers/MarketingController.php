<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class MarketingController extends Controller
{
    /**
     * Show the marketing dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        $refCode = $user->referral_code;

        // Get stats for this specific referral code
        $totalLeads = Order::where('referral_code', $refCode)->count();
        $totalClosing = Order::where('referral_code', $refCode)->where('status', 'completed')->count();

        // Get lead list
        $leads = Order::with('package')
            ->where('referral_code', $refCode)
            ->latest()
            ->limit(10)
            ->get();

        // Determine view based on role
        // Assuming Admin uses App Layout and Technician uses Technician Layout
        // We'll create a unified view that adapts or separate ones if needed.
        if ($user->hasRole('admin') || request()->is('admin/*')) {
            return view('admin.marketing.dashboard', compact('refCode', 'totalLeads', 'totalClosing', 'leads'));
        }

        return view('technician.marketing.dashboard', compact('refCode', 'totalLeads', 'totalClosing', 'leads'));
    }
}
