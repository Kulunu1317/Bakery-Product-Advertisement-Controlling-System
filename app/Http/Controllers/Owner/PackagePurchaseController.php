<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackagePurchase;
use Illuminate\Support\Facades\Auth;

class PackagePurchaseController extends Controller
{
    public function activePackages()
    {
        $packages = Package::with('questions')->where('is_active', true)->orderByRaw("FIELD(level, 'diamond', 'gold', 'silver', 'normal')")->get();

        return view('owner.packages.active', compact('packages'));
    }

    public function buy(Package $package)
    {
        PackagePurchase::create([
            'package_id' => $package->id,
            'owner_id' => Auth::id(),
            'remaining_advertisements' => $package->max_advertisements,
            'purchased_at' => now(),
            'expires_at' => now()->addDays($package->expiry_days),
            'is_active' => true,
        ]);

        return redirect()->route('owner.purchases.index')->with('status', 'Package purchased successfully.');
    }

    public function purchases()
    {
        PackagePurchase::with('package')
            ->where('owner_id', Auth::id())
            ->where('expires_at', '<', now())
            ->where('is_active', true)
            ->update(['is_active' => false]);

        $purchases = PackagePurchase::with('package')
            ->where('owner_id', Auth::id())
            ->latest()
            ->get();

        return view('owner.purchases.index', compact('purchases'));
    }
}
