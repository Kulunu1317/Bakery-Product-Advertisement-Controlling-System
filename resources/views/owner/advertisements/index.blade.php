@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">My Advertisements</h1>
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
@forelse($ads as $ad)
    <div class="bg-white rounded-xl shadow p-4">
        <img src="{{ asset($ad->image_path) }}" class="h-40 w-full object-cover rounded-lg mb-3" alt="ad">
        <h2 class="font-bold">{{ $ad->food_name }}</h2>
        <p class="text-sm text-slate-600">{{ $ad->product_category_type }} | Rs. {{ number_format($ad->product_price,2) }}</p>
        <p class="text-sm mt-1">
            <span class="px-2 py-1 rounded text-xs {{ $ad->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($ad->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                {{ ucfirst($ad->status) }}
            </span>
        </p>
        @if($ad->status === 'rejected')
            <p class="mt-2 text-xs text-red-600">{{ $ad->rejection_reason }}</p>
        @endif

        <div class="mt-4 flex gap-2">
            <a href="{{ route('owner.submissions.index', $ad) }}" class="px-3 py-1.5 rounded bg-blue-600 text-white">View Food Details</a>
            <form method="POST" action="{{ route('owner.advertisements.destroy', $ad) }}" onsubmit="return confirm('Delete your advertisement?')">
                @csrf @method('DELETE')
                <button class="px-3 py-1.5 rounded bg-red-600 text-white"><i class="bi bi-trash"></i></button>
            </form>
        </div>
    </div>
@empty
    <div class="bg-white rounded-xl shadow p-6 text-slate-500">No advertisements yet.</div>
@endforelse
</div>
@endsection
