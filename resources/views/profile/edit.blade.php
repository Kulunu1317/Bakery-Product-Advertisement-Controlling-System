@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow p-6">
    <h1 class="text-2xl font-bold mb-6">Edit Profile</h1>

    <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-lg border-slate-300" required>
        </div>
        <div>
            <label class="block text-sm mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full rounded-lg border-slate-300" required>
        </div>
        <div>
            <label class="block text-sm mb-1">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-lg border-slate-300" required>
        </div>
        <div>
            <label class="block text-sm mb-1">New Password (optional)</label>
            <input type="password" name="password" class="w-full rounded-lg border-slate-300">
        </div>
        <div>
            <label class="block text-sm mb-1">Confirm Password</label>
            <input type="password" name="password_confirmation" class="w-full rounded-lg border-slate-300">
        </div>

        <div class="flex gap-2">
            <button class="bg-orange-600 text-white px-4 py-2 rounded-lg">Update Profile</button>
            <a href="{{ route('home') }}" class="px-4 py-2 rounded bg-slate-200">Back</a>
        </div>
    </form>
</div>
@endsection
