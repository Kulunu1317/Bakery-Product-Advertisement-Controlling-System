@extends('layouts.app')

@section('content')
<div class="bg-white rounded-xl shadow p-6 max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Create Package</h1>
    <form method="POST" action="{{ route('admin.packages.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.packages._form', ['package' => new \App\Models\Package()])
    </form>
</div>
@endsection
