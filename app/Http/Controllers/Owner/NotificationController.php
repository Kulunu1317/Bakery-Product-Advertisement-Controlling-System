<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\AdvertisementSubmission;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $notifications = $user->alerts()->latest()->get();

        $user->alerts()->where('is_read', false)->update(['is_read' => true]);

        return view('owner.notifications.index', compact('notifications'));
    }

    public function submissions(Advertisement $advertisement)
    {
        abort_unless($advertisement->owner_id === Auth::id(), 403);

        $submissions = AdvertisementSubmission::with('customer')
            ->where('advertisement_id', $advertisement->id)
            ->latest()
            ->get();

        return view('owner.submissions.index', compact('advertisement', 'submissions'));
    }
}
