@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-2xl shadow p-6">
    <h1 class="text-2xl font-bold mb-1">Login</h1>
    <p class="text-slate-500 mb-6">Welcome back. Please sign in to continue.</p>

    <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-lg border-slate-300" required>
        </div>
        <div>
            <label class="block text-sm mb-1">Password</label>
            <input type="password" name="password" class="w-full rounded-lg border-slate-300" required>
        </div>
        <button class="w-full bg-orange-600 hover:bg-orange-700 text-white rounded-lg py-2 font-semibold">Login</button>
    </form>
</div>
@endsection
