<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use App\Models\Package;
use App\Models\PackagePurchase;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'owner' => redirect()->route('owner.dashboard'),
            default => redirect()->route('customer.home'),
        };
    }

    public function admin()
    {
        return view('admin.dashboard', [
            'pendingUsers' => User::where('approval_status', 'pending')->count(),
            'activePackages' => Package::where('is_active', true)->count(),
            'pendingAdvertisements' => Advertisement::where('status', 'pending')->count(),
            'approvedAdvertisements' => Advertisement::where('status', 'approved')->count(),
        ]);
    }

    public function owner()
    {
        $ownerId = Auth::id();

        return view('owner.dashboard', [
            'activePurchases' => PackagePurchase::where('owner_id', $ownerId)->where('is_active', true)->count(),
            'pendingAdvertisements' => Advertisement::where('owner_id', $ownerId)->where('status', 'pending')->count(),
            'approvedAdvertisements' => Advertisement::where('owner_id', $ownerId)->where('status', 'approved')->count(),
            'rejectedAdvertisements' => Advertisement::where('owner_id', $ownerId)->where('status', 'rejected')->count(),
        ]);
    }
}
