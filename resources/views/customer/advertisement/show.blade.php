@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow overflow-hidden">
    <img src="{{ asset($advertisement->image_path) }}" class="h-72 w-full object-cover" alt="ad">
    <div class="p-6">
        <h1 class="text-2xl font-bold">{{ $advertisement->food_name }}</h1>
        <p class="text-slate-600">{{ $advertisement->product_category_type }} | {{ $advertisement->company_name }}</p>
        <p class="font-semibold mt-1 mb-4">Rs. {{ number_format($advertisement->product_price,2) }}</p>

        <form method="POST" action="{{ route('customer.advertisements.submit', $advertisement) }}" class="grid md:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-sm mb-1">Name</label>
                <input type="text" name="name" class="w-full rounded-lg border-slate-300" value="{{ old('name', auth()->user()->name) }}" required>
            </div>
            <div>
                <label class="block text-sm mb-1">Email</label>
                <input type="email" name="email" class="w-full rounded-lg border-slate-300" value="{{ old('email', auth()->user()->email) }}" required>
            </div>
            <div>
                <label class="block text-sm mb-1">Phone</label>
                <input type="text" name="phone" class="w-full rounded-lg border-slate-300" value="{{ old('phone', auth()->user()->phone) }}" required>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm mb-1">Message</label>
                <textarea name="message" rows="4" class="w-full rounded-lg border-slate-300" required>{{ old('message') }}</textarea>
            </div>
            <button class="md:col-span-2 bg-orange-600 text-white rounded-lg py-2">Submit Details</button>
        </form>
    </div>
</div>
@endsection
