<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\UserNotification;

class AdvertisementApprovalController extends Controller
{
    public function index()
    {
        $advertisements = Advertisement::with(['owner', 'package'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('admin.advertisements.pending', compact('advertisements'));
    }

    public function approve(Advertisement $advertisement)
    {
        $advertisement->update([
            'status' => 'approved',
            'approved_at' => now(),
            'expires_at' => $advertisement->purchase->expires_at,
        ]);

        return back()->with('status', 'Advertisement approved.');
    }

    public function reject(Advertisement $advertisement)
    {
        $advertisement->update([
            'status' => 'rejected',
            'rejection_reason' => request('reason', 'Rejected by admin.'),
        ]);

        UserNotification::create([
            'user_id' => $advertisement->owner_id,
            'title' => 'Advertisement Rejected',
            'message' => 'Your advertisement "'.$advertisement->food_name.'" was rejected by admin.',
        ]);

        return back()->with('status', 'Advertisement rejected.');
    }
}
