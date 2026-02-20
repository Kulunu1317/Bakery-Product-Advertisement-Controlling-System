@extends('layouts.app')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-3 mb-6">
    <h1 class="text-2xl font-bold">Sales Category Packages</h1>
    <a href="{{ route('admin.packages.create') }}" class="bg-orange-600 text-white px-4 py-2 rounded-lg"><i class="bi bi-plus-circle"></i> Create Package</a>
</div>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach($packages as $package)
        <div class="bg-white rounded-xl shadow p-4">
            @if($package->image_path)
                <img src="{{ asset($package->image_path) }}" class="w-full h-40 object-cover rounded-lg mb-3" alt="package image">
            @endif
            <div class="flex justify-between items-start gap-2">
                <h2 class="font-bold text-lg">{{ $package->name }}</h2>
                <span class="text-xs px-2 py-1 rounded bg-slate-100">{{ strtoupper($package->level) }}</span>
            </div>
            <p class="text-sm text-slate-500">Max Ads: {{ $package->max_advertisements }}</p>
            <p class="text-sm text-slate-500">Expire: {{ $package->expiry_days }} days</p>
            <p class="font-semibold mt-2">Rs. {{ number_format($package->price, 2) }}</p>
            <div class="mt-3 text-xs text-slate-600">Additional Questions: {{ $package->questions->count() }}</div>

            <div class="mt-4 flex gap-2">
                <a href="{{ route('admin.packages.edit', $package) }}" class="px-3 py-1.5 rounded bg-blue-600 text-white"><i class="bi bi-pencil-square"></i> Edit</a>
                <form method="POST" action="{{ route('admin.packages.destroy', $package) }}" onsubmit="return confirm('Delete package?')">
                    @csrf @method('DELETE')
                    <button class="px-3 py-1.5 rounded bg-red-600 text-white"><i class="bi bi-trash"></i> Delete</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
