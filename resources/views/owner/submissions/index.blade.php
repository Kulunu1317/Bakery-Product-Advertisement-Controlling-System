@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">View Food Details - {{ $advertisement->food_name }}</h1>
    <a href="{{ route('owner.advertisements.index') }}" class="px-3 py-2 rounded bg-slate-200">Back</a>
</div>

<div class="space-y-4">
@forelse($submissions as $submission)
    <div class="bg-white rounded-xl shadow p-4">
        <div class="font-semibold">{{ $submission->customer->name }}</div>
        <div class="text-sm text-slate-600">{{ $submission->customer->email }} | {{ $submission->customer->phone }}</div>
        <div class="mt-2 text-sm">
            <p><strong>Name:</strong> {{ $submission->submission_data['name'] ?? '' }}</p>
            <p><strong>Email:</strong> {{ $submission->submission_data['email'] ?? '' }}</p>
            <p><strong>Phone:</strong> {{ $submission->submission_data['phone'] ?? '' }}</p>
            <p><strong>Message:</strong> {{ $submission->submission_data['message'] ?? '' }}</p>
        </div>
    </div>
@empty
    <div class="bg-white rounded-xl shadow p-6 text-slate-500">No customer submissions yet.</div>
@endforelse
</div>
@endsection
