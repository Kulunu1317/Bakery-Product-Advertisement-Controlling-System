@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Bakery Owner Dashboard</h1>
<div class="grid md:grid-cols-4 gap-4">
    <div class="bg-white rounded-xl shadow p-4"><div class="text-slate-500">Active Purchases</div><div class="text-3xl font-bold">{{ $activePurchases }}</div></div>
    <div class="bg-white rounded-xl shadow p-4"><div class="text-slate-500">Pending Ads</div><div class="text-3xl font-bold">{{ $pendingAdvertisements }}</div></div>
    <div class="bg-white rounded-xl shadow p-4"><div class="text-slate-500">Approved Ads</div><div class="text-3xl font-bold">{{ $approvedAdvertisements }}</div></div>
    <div class="bg-white rounded-xl shadow p-4"><div class="text-slate-500">Rejected Ads</div><div class="text-3xl font-bold">{{ $rejectedAdvertisements }}</div></div>
</div>
@endsection
