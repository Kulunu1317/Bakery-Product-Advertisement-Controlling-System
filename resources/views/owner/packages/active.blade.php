@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Active Package</h1>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach($packages as $package)
    <div class="bg-white rounded-xl shadow p-4">
        @if($package->image_path)
            <img src="{{ asset($package->image_path) }}" class="w-full h-44 object-cover rounded-lg mb-3" alt="package">
        @endif
        <div class="flex justify-between items-center mb-1">
            <h2 class="font-bold">{{ $package->name }}</h2>
            <span class="px-2 py-1 rounded text-xs bg-orange-100 text-orange-700">{{ strtoupper($package->level) }}</span>
        </div>
        <p class="text-sm">Max Advertisements: {{ $package->max_advertisements }}</p>
        <p class="text-sm">Expires after buying: {{ $package->expiry_days }} days</p>
        <p class="text-sm">Price: Rs. {{ number_format($package->price,2) }}</p>

        <div class="mt-3 p-3 bg-slate-50 rounded-lg text-sm">
            <div class="font-semibold mb-1">View Form Structure</div>
            <ul class="list-disc pl-4 space-y-1 text-slate-600">
                <li>Product Category Type</li><li>Food Name</li><li>Company Name</li><li>Bakery Product Image</li><li>Product Manufacture Date</li><li>Product Price</li><li>Cash only Discount</li><li>Location</li><li>Telephone No</li>
                @foreach($package->questions as $q)
                    <li>{{ $q->question }}</li>
                @endforeach
            </ul>
        </div>

        <form method="POST" action="{{ route('owner.packages.buy', $package) }}" class="mt-4">@csrf
            <button class="w-full bg-orange-600 text-white rounded-lg py-2">Buy Package</button>
        </form>
    </div>
    @endforeach
</div>
@endsection
