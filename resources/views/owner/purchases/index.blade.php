@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">My Purchased Packages</h1>

<div class="space-y-4">
@forelse($purchases as $purchase)
    <div class="bg-white rounded-xl shadow p-4">
        <div class="flex flex-wrap justify-between gap-2">
            <div>
                <h2 class="font-bold">{{ $purchase->package->name }} ({{ strtoupper($purchase->package->level) }})</h2>
                <p class="text-sm text-slate-600">Remaining advertisements: {{ $purchase->remaining_advertisements }}</p>
                <p class="text-sm text-slate-600">Expires at: {{ $purchase->expires_at->format('Y-m-d H:i') }}</p>
            </div>
            <div>
                @if($purchase->is_active && $purchase->remaining_advertisements > 0)
                    <a href="{{ route('owner.advertisements.create', $purchase) }}" class="bg-orange-600 text-white px-4 py-2 rounded-lg inline-block">Place Advertisement</a>
                @else
                    <span class="px-3 py-2 rounded bg-slate-200 text-slate-600">Unavailable</span>
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="bg-white rounded-xl shadow p-6 text-slate-500">No packages purchased yet.</div>
@endforelse
</div>
@endsection
