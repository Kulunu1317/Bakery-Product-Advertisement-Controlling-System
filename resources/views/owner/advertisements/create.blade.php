@extends('layouts.app')

@section('content')
<div class="bg-white rounded-xl shadow p-6 max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Create Advertisement</h1>

    <form method="POST" action="{{ route('owner.advertisements.store', $purchase) }}" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-4">
        @csrf
        <div>
            <label class="block text-sm mb-1">Product Category Type</label>
            <input type="text" name="product_category_type" value="{{ old('product_category_type') }}" class="w-full rounded-lg border-slate-300" required>
        </div>
        <div>
            <label class="block text-sm mb-1">Food Name</label>
            <input type="text" name="food_name" value="{{ old('food_name') }}" class="w-full rounded-lg border-slate-300" required>
        </div>
        <div>
            <label class="block text-sm mb-1">Company Name</label>
            <input type="text" name="company_name" value="{{ old('company_name') }}" class="w-full rounded-lg border-slate-300" required>
        </div>
        <div>
            <label class="block text-sm mb-1">Bakery Product Image</label>
            <input type="file" name="image" class="w-full rounded-lg border-slate-300" required>
        </div>
        <div>
            <label class="block text-sm mb-1">Product Manufacture Date</label>
            <input type="date" name="manufacture_date" value="{{ old('manufacture_date') }}" class="w-full rounded-lg border-slate-300" required>
        </div>
        <div>
            <label class="block text-sm mb-1">Product Price</label>
            <input type="number" step="0.01" name="product_price" value="{{ old('product_price') }}" class="w-full rounded-lg border-slate-300" required>
        </div>
        <div>
            <label class="block text-sm mb-1">Location</label>
            <input type="text" name="location" value="{{ old('location') }}" class="w-full rounded-lg border-slate-300" required>
        </div>
        <div>
            <label class="block text-sm mb-1">Telephone No</label>
            <input type="text" name="telephone_no" value="{{ old('telephone_no') }}" class="w-full rounded-lg border-slate-300" required>
        </div>

        <label class="md:col-span-2 flex items-center gap-2 bg-orange-50 rounded-lg p-3 border border-orange-200">
            <input type="checkbox" name="cash_only_discount" value="1" {{ old('cash_only_discount') ? 'checked' : '' }}>
            <span>Cash only Discount</span>
        </label>

        @if($purchase->package->questions->count())
            <div class="md:col-span-2">
                <h3 class="font-semibold mb-2">Additional Questions</h3>
                <div class="space-y-3">
                    @foreach($purchase->package->questions as $question)
                        <div>
                            <label class="block text-sm mb-1">{{ $question->question }}</label>
                            <input type="text" name="questions[{{ $question->id }}]" class="w-full rounded-lg border-slate-300" value="{{ old('questions.'.$question->id) }}">
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <button class="md:col-span-2 bg-orange-600 text-white rounded-lg py-2">Submit Advertisement</button>
    </form>
</div>
@endsection
