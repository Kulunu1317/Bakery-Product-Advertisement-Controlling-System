@php
    $levels = ['normal', 'silver', 'gold', 'diamond'];
    $existingQuestions = old('questions', $package->questions->pluck('question')->toArray() ?? []);
@endphp

<div class="grid md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm mb-1">Package Name</label>
        <input type="text" name="name" value="{{ old('name', $package->name ?? '') }}" class="w-full rounded-lg border-slate-300" required>
    </div>

    <div>
        <label class="block text-sm mb-1">Package Level</label>
        <select name="level" class="w-full rounded-lg border-slate-300" required>
            @foreach($levels as $level)
                <option value="{{ $level }}" @selected(old('level', $package->level ?? '') === $level)>{{ ucfirst($level) }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm mb-1">Maximum Advertisements</label>
        <input type="number" min="1" name="max_advertisements" value="{{ old('max_advertisements', $package->max_advertisements ?? 1) }}" class="w-full rounded-lg border-slate-300" required>
    </div>

    <div>
        <label class="block text-sm mb-1">Package Expiry (Days)</label>
        <input type="number" min="1" name="expiry_days" value="{{ old('expiry_days', $package->expiry_days ?? 30) }}" class="w-full rounded-lg border-slate-300" required>
    </div>

    <div>
        <label class="block text-sm mb-1">Package Price</label>
        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $package->price ?? '') }}" class="w-full rounded-lg border-slate-300" required>
    </div>

    <div>
        <label class="block text-sm mb-1">Package Image</label>
        <input type="file" name="image" class="w-full rounded-lg border-slate-300">
    </div>

    <div class="md:col-span-2">
        <h3 class="font-semibold mb-2">Additional Text Questions</h3>
        <div class="space-y-2" id="question-wrapper">
            @for($i = 0; $i < max(3, count($existingQuestions)); $i++)
                <input type="text" name="questions[]" value="{{ $existingQuestions[$i] ?? '' }}" class="w-full rounded-lg border-slate-300" placeholder="Type an additional question">
            @endfor
        </div>
    </div>
</div>

<button class="mt-6 bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg">Submit Package</button>
