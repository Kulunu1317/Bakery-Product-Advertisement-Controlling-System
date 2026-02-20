@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl shadow p-6">
    <h1 class="text-2xl font-bold mb-6">Register</h1>

    <form method="POST" action="{{ route('register.submit') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @csrf
        <div class="md:col-span-2">
            <label class="block text-sm mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-lg border-slate-300" required>
        </div>
        <div>
            <label class="block text-sm mb-1">User Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-lg border-slate-300" required>
        </div>
        <div>
            <label class="block text-sm mb-1">Phone Number</label>
            <input type="text" name="phone" value="{{ old('phone') }}" class="w-full rounded-lg border-slate-300" required>
        </div>
        <div>
            <label class="block text-sm mb-1">Password</label>
            <input type="password" name="password" class="w-full rounded-lg border-slate-300" required>
        </div>
        <div>
            <label class="block text-sm mb-1">Confirm Password</label>
            <input type="password" name="password_confirmation" class="w-full rounded-lg border-slate-300" required>
        </div>

        <label class="md:col-span-2 flex items-center gap-2 bg-orange-50 rounded-lg p-3 border border-orange-200">
            <input type="checkbox" name="is_customer" value="1" {{ old('is_customer') ? 'checked' : '' }}>
            <span>Are you customer? (checked = Customer, unchecked = Bakery Owner)</span>
        </label>

        <button class="md:col-span-2 bg-orange-600 hover:bg-orange-700 text-white rounded-lg py-2 font-semibold">Submit Registration Request</button>
    </form>
</div>
@endsection
