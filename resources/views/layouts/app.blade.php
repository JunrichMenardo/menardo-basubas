<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - ShoeHub</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen">
    <script>
        window.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    </script>
    <header class="bg-white/95 backdrop-blur border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap gap-3 justify-between items-center">
            <a href="{{ route('home') }}" class="font-extrabold text-lg tracking-tight text-slate-900">ShoeHub</a>
            <nav class="flex flex-wrap items-center gap-2 text-sm">
                @auth
                    @if (auth()->user()->role === 'customer')
                        <a href="{{ route('customer.dashboard') }}" class="px-3 py-1.5 rounded-lg hover:bg-slate-100">Customer</a>
                        <a href="{{ route('customer.products.index') }}" class="px-3 py-1.5 rounded-lg hover:bg-slate-100">Shop</a>
                        <a href="{{ route('customer.favorites.index') }}" class="px-3 py-1.5 rounded-lg hover:bg-slate-100">Favorites</a>
                        <a href="{{ route('customer.cart.index') }}" class="px-3 py-1.5 rounded-lg hover:bg-slate-100">Cart</a>
                        <a href="{{ route('customer.orders.index') }}" class="px-3 py-1.5 rounded-lg hover:bg-slate-100">Orders</a>
                    @elseif (auth()->user()->role === 'seller')
                        <a href="{{ route('seller.dashboard') }}" class="px-3 py-1.5 rounded-lg hover:bg-slate-100">Seller</a>
                        <a href="{{ route('seller.products.index') }}" class="px-3 py-1.5 rounded-lg hover:bg-slate-100">Products</a>
                        <a href="{{ route('seller.orders.index') }}" class="px-3 py-1.5 rounded-lg hover:bg-slate-100">Orders</a>
                    @elseif (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg hover:bg-slate-100">Admin</a>
                        <a href="{{ route('admin.users.index') }}" class="px-3 py-1.5 rounded-lg hover:bg-slate-100">Users</a>
                        <a href="{{ route('admin.products.index') }}" class="px-3 py-1.5 rounded-lg hover:bg-slate-100">Products</a>
                        <a href="{{ route('admin.orders.index') }}" class="px-3 py-1.5 rounded-lg hover:bg-slate-100">Orders</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white rounded-lg">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg hover:bg-slate-100">Login</a>
                    <a href="{{ route('register') }}" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white hover:bg-slate-800">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-8">
        @if (session('success'))
            <div class="mb-4 p-3 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-3 rounded-xl border border-red-200 bg-red-50 text-red-700">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
