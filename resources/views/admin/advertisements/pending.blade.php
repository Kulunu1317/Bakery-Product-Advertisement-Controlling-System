@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Approve Advertisements</h1>

<div class="grid lg:grid-cols-2 gap-4">
@forelse($advertisements as $ad)
    <div class="bg-white rounded-xl shadow p-4">
        <img src="{{ asset($ad->image_path) }}" class="h-48 w-full object-cover rounded-lg mb-3" alt="ad">
        <h2 class="text-xl font-bold">{{ $ad->food_name }}</h2>
        <p class="text-slate-600">Category: {{ $ad->product_category_type }}</p>
        <p class="text-slate-600">Company: {{ $ad->company_name }}</p>
        <p class="text-slate-600">Owner: {{ $ad->owner->name }}</p>
        <p class="font-semibold mt-1">Rs. {{ number_format($ad->product_price, 2) }}</p>

        <div class="flex gap-2 mt-4">
            <form method="POST" action="{{ route('admin.advertisements.approve', $ad) }}">@csrf<button class="px-4 py-2 rounded bg-emerald-600 text-white">Approve</button></form>
            <form method="POST" action="{{ route('admin.advertisements.reject', $ad) }}" class="flex gap-2">@csrf
                <input type="text" name="reason" placeholder="Reason" class="rounded border-slate-300 text-sm">
                <button class="px-4 py-2 rounded bg-red-600 text-white">Reject</button>
            </form>
        </div>
    </div>
@empty
    <div class="bg-white rounded-xl shadow p-6 text-slate-500">No pending advertisements.</div>
@endforelse
</div>
@endsection
