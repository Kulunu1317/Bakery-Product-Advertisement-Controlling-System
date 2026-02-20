@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Notification Panel</h1>
<div class="space-y-3">
@forelse($notifications as $item)
    <div class="bg-white rounded-xl shadow p-4">
        <div class="font-semibold">{{ $item->title }}</div>
        <div class="text-slate-600 text-sm">{{ $item->message }}</div>
        <div class="text-xs text-slate-400 mt-1">{{ $item->created_at->diffForHumans() }}</div>
    </div>
@empty
    <div class="bg-white rounded-xl shadow p-6 text-slate-500">No notifications.</div>
@endforelse
</div>
@endsection
