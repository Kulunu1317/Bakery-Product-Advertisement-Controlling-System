<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\AdvertisementSubmission;
use App\Models\UserNotification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function home(Request $request)
    {
        Advertisement::whereNotNull('expires_at')->where('expires_at', '<', now())->delete();

        $query = Advertisement::with(['owner', 'package'])
            ->where('status', 'approved')
            ->orderByRaw("FIELD((SELECT level FROM packages WHERE packages.id = advertisements.package_id), 'diamond', 'gold', 'silver', 'normal')");

        /** @var User|null $authUser */
        $authUser = Auth::user();

        if ($authUser?->isCustomer()) {
            $request->validate([
                'category' => ['nullable', 'string', 'max:255'],
                'food_name' => ['nullable', 'string', 'max:255'],
            ]);

            if ($request->filled('category')) {
                $query->where('product_category_type', 'like', '%'.$request->category.'%');
            }

            if ($request->filled('food_name')) {
                $query->where('food_name', 'like', '%'.$request->food_name.'%');
            }
        }

        $advertisements = $query->latest()->paginate(9)->withQueryString();

        return view('customer.home', compact('advertisements'));
    }

    public function show(Advertisement $advertisement)
    {
        abort_if($advertisement->status !== 'approved', 404);

        $advertisement->load(['questionAnswers.question', 'owner']);

        return view('customer.advertisement.show', compact('advertisement'));
    }

    public function submit(Request $request, Advertisement $advertisement)
    {
        abort_if($advertisement->status !== 'approved', 404);

        /** @var User|null $authUser */
        $authUser = Auth::user();

        abort_unless($authUser?->isCustomer(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        AdvertisementSubmission::create([
            'advertisement_id' => $advertisement->id,
            'customer_id' => Auth::id(),
            'submission_data' => $validated,
        ]);

        UserNotification::create([
            'user_id' => $advertisement->owner_id,
            'title' => 'New Customer Detail Alert',
            'message' => 'A customer submitted details for your advertisement: '.$advertisement->food_name,
        ]);

        return back()->with('status', 'Details submitted successfully.');
    }
}
