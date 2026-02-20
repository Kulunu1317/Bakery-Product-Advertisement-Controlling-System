<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::with('questions')->latest()->get();

        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'level' => ['required', Rule::in(['normal', 'silver', 'gold', 'diamond'])],
            'max_advertisements' => ['required', 'integer', 'min:1'],
            'expiry_days' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'max:3072'],
            'questions' => ['nullable', 'array'],
            'questions.*' => ['nullable', 'string', 'max:255'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            if (!is_dir(public_path('assets/packages'))) {
                mkdir(public_path('assets/packages'), 0755, true);
            }
            $file = $request->file('image');
            $fileName = uniqid('pkg_').'.'.$file->getClientOriginalExtension();
            $file->move(public_path('assets/packages'), $fileName);
            $imagePath = 'assets/packages/'.$fileName;
        }

        $package = Package::create([
            'created_by' => Auth::id(),
            'name' => $validated['name'],
            'level' => $validated['level'],
            'max_advertisements' => $validated['max_advertisements'],
            'expiry_days' => $validated['expiry_days'],
            'price' => $validated['price'],
            'image_path' => $imagePath,
        ]);

        foreach (($validated['questions'] ?? []) as $question) {
            if (!blank($question)) {
                $package->questions()->create(['question' => $question]);
            }
        }

        return redirect()->route('admin.packages.index')->with('status', 'Package created.');
    }

    public function edit(Package $package)
    {
        $package->load('questions');

        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'level' => ['required', Rule::in(['normal', 'silver', 'gold', 'diamond'])],
            'max_advertisements' => ['required', 'integer', 'min:1'],
            'expiry_days' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'max:3072'],
            'questions' => ['nullable', 'array'],
            'questions.*' => ['nullable', 'string', 'max:255'],
        ]);

        if ($request->hasFile('image')) {
            if (!is_dir(public_path('assets/packages'))) {
                mkdir(public_path('assets/packages'), 0755, true);
            }
            if ($package->image_path) {
                $existingPath = public_path($package->image_path);
                if (file_exists($existingPath)) {
                    unlink($existingPath);
                }
            }
            $file = $request->file('image');
            $fileName = uniqid('pkg_').'.'.$file->getClientOriginalExtension();
            $file->move(public_path('assets/packages'), $fileName);
            $package->image_path = 'assets/packages/'.$fileName;
        }

        $package->fill([
            'name' => $validated['name'],
            'level' => $validated['level'],
            'max_advertisements' => $validated['max_advertisements'],
            'expiry_days' => $validated['expiry_days'],
            'price' => $validated['price'],
        ])->save();

        $package->questions()->delete();
        foreach (($validated['questions'] ?? []) as $question) {
            if (!blank($question)) {
                $package->questions()->create(['question' => $question]);
            }
        }

        return redirect()->route('admin.packages.index')->with('status', 'Package updated.');
    }

    public function destroy(Package $package)
    {
        if ($package->image_path) {
            $existingPath = public_path($package->image_path);
            if (file_exists($existingPath)) {
                unlink($existingPath);
            }
        }

        $package->delete();

        return back()->with('status', 'Package deleted.');
    }
}
