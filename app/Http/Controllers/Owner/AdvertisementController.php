<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\PackagePurchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdvertisementController extends Controller
{
    public function index()
    {
        $ads = Advertisement::with('package')->where('owner_id', Auth::id())->latest()->get();

        return view('owner.advertisements.index', compact('ads'));
    }

    public function create(PackagePurchase $purchase)
    {
        abort_unless($purchase->owner_id === Auth::id(), 403);
        abort_if(!$purchase->is_active || $purchase->remaining_advertisements <= 0 || $purchase->expires_at->isPast(), 422, 'Package is not available for posting.');

        $purchase->load('package.questions');

        return view('owner.advertisements.create', compact('purchase'));
    }

    public function store(Request $request, PackagePurchase $purchase)
    {
        abort_unless($purchase->owner_id === Auth::id(), 403);

        if (!$purchase->is_active || $purchase->remaining_advertisements <= 0 || $purchase->expires_at->isPast()) {
            return back()->withErrors(['package' => 'Package limit reached or expired.']);
        }

        $validated = $request->validate([
            'product_category_type' => ['required', 'string', 'max:255'],
            'food_name' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'max:3072'],
            'manufacture_date' => ['required', 'date'],
            'product_price' => ['required', 'numeric', 'min:0'],
            'cash_only_discount' => ['nullable', 'boolean'],
            'location' => ['required', 'string', 'max:255'],
            'telephone_no' => ['required', 'string', 'max:30'],
            'questions' => ['nullable', 'array'],
        ]);

        if (!is_dir(public_path('assets/advertisements'))) {
            mkdir(public_path('assets/advertisements'), 0755, true);
        }

        $file = $request->file('image');
        $fileName = uniqid('ad_').'.'.$file->getClientOriginalExtension();
        $file->move(public_path('assets/advertisements'), $fileName);

        $ad = Advertisement::create([
            'owner_id' => Auth::id(),
            'package_id' => $purchase->package_id,
            'package_purchase_id' => $purchase->id,
            'product_category_type' => $validated['product_category_type'],
            'food_name' => $validated['food_name'],
            'company_name' => $validated['company_name'],
            'image_path' => 'assets/advertisements/'.$fileName,
            'manufacture_date' => $validated['manufacture_date'],
            'product_price' => $validated['product_price'],
            'cash_only_discount' => (bool) ($validated['cash_only_discount'] ?? false),
            'location' => $validated['location'],
            'telephone_no' => $validated['telephone_no'],
            'status' => 'pending',
        ]);

        foreach ($purchase->package->questions as $question) {
            $answer = $validated['questions'][$question->id] ?? null;
            $ad->questionAnswers()->create([
                'package_question_id' => $question->id,
                'answer' => $answer,
            ]);
        }

        $purchase->decrement('remaining_advertisements');

        return redirect()->route('owner.advertisements.index')->with('status', 'Advertisement submitted for admin approval.');
    }

    public function destroy(Advertisement $advertisement)
    {
        abort_unless($advertisement->owner_id === Auth::id(), 403);

        if ($advertisement->image_path) {
            $existingPath = public_path($advertisement->image_path);
            if (file_exists($existingPath)) {
                unlink($existingPath);
            }
        }

        $advertisement->delete();

        return back()->with('status', 'Your advertisement was deleted.');
    }
}
