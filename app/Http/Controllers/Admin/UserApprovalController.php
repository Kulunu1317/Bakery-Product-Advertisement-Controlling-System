<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserApprovalController extends Controller
{
    public function index()
    {
        $requests = User::whereIn('role', ['owner', 'customer'])
            ->where('approval_status', 'pending')
            ->latest()
            ->get();

        return view('admin.users.requests', compact('requests'));
    }

    public function approve(User $user)
    {
        $user->update([
            'approval_status' => 'approved',
            'approved_at' => now(),
        ]);

        return back()->with('status', 'User approved.');
    }

    public function reject(User $user)
    {
        $user->update([
            'approval_status' => 'rejected',
        ]);

        return back()->with('status', 'User rejected.');
    }
}
