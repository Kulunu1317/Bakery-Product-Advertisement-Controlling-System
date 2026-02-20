@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Admin Dashboard</h1>
<div class="grid md:grid-cols-4 gap-4">
    <div class="bg-white rounded-xl shadow p-4"><div class="text-slate-500">Pending Register Requests</div><div class="text-3xl font-bold">{{ $pendingUsers }}</div></div>
    <div class="bg-white rounded-xl shadow p-4"><div class="text-slate-500">Active Packages</div><div class="text-3xl font-bold">{{ $activePackages }}</div></div>
    <div class="bg-white rounded-xl shadow p-4"><div class="text-slate-500">Pending Advertisements</div><div class="text-3xl font-bold">{{ $pendingAdvertisements }}</div></div>
    <div class="bg-white rounded-xl shadow p-4"><div class="text-slate-500">Approved Advertisements</div><div class="text-3xl font-bold">{{ $approvedAdvertisements }}</div></div>
</div>
@endsection
