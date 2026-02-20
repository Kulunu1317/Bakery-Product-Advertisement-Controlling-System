@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow p-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">My Profile</h1>
        <a href="{{ route('profile.edit') }}" class="px-3 py-2 rounded bg-blue-600 text-white"><i class="bi bi-pencil-square"></i> Edit</a>
    </div>

    <div class="grid md:grid-cols-2 gap-4 text-sm">
        <div class="bg-slate-50 rounded p-3"><div class="text-slate-500">Name</div><div class="font-semibold">{{ $user->name }}</div></div>
        <div class="bg-slate-50 rounded p-3"><div class="text-slate-500">Email</div><div class="font-semibold">{{ $user->email }}</div></div>
        <div class="bg-slate-50 rounded p-3"><div class="text-slate-500">Phone</div><div class="font-semibold">{{ $user->phone }}</div></div>
        <div class="bg-slate-50 rounded p-3"><div class="text-slate-500">Role</div><div class="font-semibold">{{ ucfirst($user->role) }}</div></div>
    </div>

    <a href="{{ route('home') }}" class="mt-6 inline-block px-4 py-2 rounded bg-slate-200">Back to Home</a>
</div>
@endsection
