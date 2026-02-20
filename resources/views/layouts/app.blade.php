<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Bakery Ads') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-slate-100 text-slate-800">
    <nav class="bg-gradient-to-r from-orange-600 to-rose-600 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap justify-between items-center gap-3">
            <a href="{{ route('home') }}" class="font-bold text-xl flex items-center gap-2">
                <i class="bi bi-shop"></i> Bakery Product Advertisement System
            </a>

            <div class="flex flex-wrap items-center gap-2 text-sm">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded bg-white/20 hover:bg-white/30">Dashboard</a>
                        <a href="{{ route('admin.users.requests') }}" class="px-3 py-1.5 rounded bg-white/20 hover:bg-white/30">Register Requests</a>
                        <a href="{{ route('admin.packages.index') }}" class="px-3 py-1.5 rounded bg-white/20 hover:bg-white/30">Create Package</a>
                        <a href="{{ route('admin.advertisements.pending') }}" class="px-3 py-1.5 rounded bg-white/20 hover:bg-white/30">Approve Advertisement</a>
                    @elseif(auth()->user()->isOwner())
                        <a href="{{ route('owner.dashboard') }}" class="px-3 py-1.5 rounded bg-white/20 hover:bg-white/30">Dashboard</a>
                        <a href="{{ route('owner.packages.active') }}" class="px-3 py-1.5 rounded bg-white/20 hover:bg-white/30">Active Package</a>
                        <a href="{{ route('owner.purchases.index') }}" class="px-3 py-1.5 rounded bg-white/20 hover:bg-white/30">My Purchases</a>
                        <a href="{{ route('owner.advertisements.index') }}" class="px-3 py-1.5 rounded bg-white/20 hover:bg-white/30">My Advertisements</a>
                        <a href="{{ route('owner.notifications.index') }}" class="px-3 py-1.5 rounded bg-white/20 hover:bg-white/30">Notifications</a>
                    @else
                        <a href="{{ route('customer.home') }}" class="px-3 py-1.5 rounded bg-white/20 hover:bg-white/30">Home</a>
                    @endif

                    <a href="{{ route('profile.show') }}" class="px-3 py-1.5 rounded bg-white/20 hover:bg-white/30">Profile</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button class="px-3 py-1.5 rounded bg-black/25 hover:bg-black/35"><i class="bi bi-box-arrow-right"></i> Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-1.5 rounded bg-white/20 hover:bg-white/30">Login</a>
                    <a href="{{ route('register') }}" class="px-3 py-1.5 rounded bg-white/20 hover:bg-white/30">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto p-4 md:p-8">
        @if(session('status'))
            <div class="mb-4 rounded-lg bg-emerald-100 border border-emerald-300 p-3 text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 rounded-lg bg-red-100 border border-red-300 p-3 text-red-800">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
