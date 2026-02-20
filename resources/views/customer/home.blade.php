@extends('layouts.app')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-3 mb-6">
    <h1 class="text-2xl font-bold">Bakery Advertisements</h1>
    @if(auth()->check() && auth()->user()->isCustomer())
    <form method="GET" action="{{ route('customer.home') }}" class="flex flex-wrap gap-2">
        <input type="text" name="category" value="{{ request('category') }}" placeholder="Search Category (Food, Beverage)" class="rounded-lg border-slate-300">
        <input type="text" name="food_name" value="{{ request('food_name') }}" placeholder="Search Food (Rolls, Roti, Rice)" class="rounded-lg border-slate-300">
        <button class="bg-orange-600 text-white px-4 rounded-lg">Search</button>
    </form>
    @endif
</div>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
@forelse($advertisements as $ad)
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <img src="{{ asset($ad->image_path) }}" class="h-48 w-full object-cover" alt="advertisement">
        <div class="p-4">
            <div class="flex justify-between items-center gap-2 mb-1">
                <h2 class="font-bold text-lg">{{ $ad->food_name }}</h2>
                <span class="text-xs px-2 py-1 rounded bg-indigo-100 text-indigo-700">{{ strtoupper($ad->package->level) }}</span>
            </div>
            <p class="text-sm text-slate-600">{{ $ad->product_category_type }} | {{ $ad->company_name }}</p>
            <p class="font-semibold mt-1">Rs. {{ number_format($ad->product_price,2) }}</p>
            @auth
                @if(auth()->user()->isCustomer())
                    <a href="{{ route('customer.advertisements.show', $ad) }}" class="mt-3 inline-block w-full text-center bg-orange-600 text-white rounded-lg py-2">Enter Details</a>
                @endif
            @endauth
        </div>
    </div>
@empty
    <div class="bg-white rounded-xl shadow p-6 text-slate-500">No advertisements found.</div>
@endforelse
</div>

<div class="mt-6">{{ $advertisements->links() }}</div>
@endsection
