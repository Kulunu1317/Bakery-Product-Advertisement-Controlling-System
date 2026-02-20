@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Registration Requests</h1>

<div class="bg-white rounded-xl shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-100">
            <tr>
                <th class="p-3 text-left">Name</th>
                <th class="p-3 text-left">Email</th>
                <th class="p-3 text-left">Phone</th>
                <th class="p-3 text-left">Type</th>
                <th class="p-3 text-left">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $request)
                <tr class="border-t">
                    <td class="p-3">{{ $request->name }}</td>
                    <td class="p-3">{{ $request->email }}</td>
                    <td class="p-3">{{ $request->phone }}</td>
                    <td class="p-3">{{ ucfirst($request->role) }}</td>
                    <td class="p-3 flex gap-2">
                        <form method="POST" action="{{ route('admin.users.approve', $request) }}">@csrf<button class="px-3 py-1 rounded bg-emerald-600 text-white">Approve</button></form>
                        <form method="POST" action="{{ route('admin.users.reject', $request) }}">@csrf<button class="px-3 py-1 rounded bg-red-600 text-white">Reject</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-4 text-center text-slate-500">No pending requests.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
