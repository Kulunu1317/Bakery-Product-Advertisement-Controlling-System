@extends('layouts.app')

@section('content')
<div class="bg-white rounded-xl shadow p-6 max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Edit Package</h1>
    <form method="POST" action="{{ route('admin.packages.update', $package) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.packages._form', ['package' => $package])
    </form>
</div>
@endsection
