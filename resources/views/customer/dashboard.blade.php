@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-2">Customer Dashboard</h1>
<p class="text-slate-600 mb-6">Browse shoes, save favorites, manage your cart, and track every order in one place.</p>
<div class="grid md:grid-cols-3 gap-4 mb-6">
    <a href="{{ route('customer.products.index') }}" class="bg-white border border-slate-200 rounded-xl p-5 hover:shadow-sm">
        <p class="font-semibold text-slate-900">Browse Shoes</p>
        <p class="text-sm text-slate-500 mt-1">Search and filter by brand, category, and price.</p>
    </a>
    <a href="{{ route('customer.favorites.index') }}" class="bg-white border border-slate-200 rounded-xl p-5 hover:shadow-sm">
        <p class="font-semibold text-slate-900">Favorites</p>
        <p class="text-sm text-slate-500 mt-1">View shoes you saved for quick comparison.</p>
    </a>
    <a href="{{ route('customer.orders.index') }}" class="bg-white border border-slate-200 rounded-xl p-5 hover:shadow-sm">
        <p class="font-semibold text-slate-900">My Orders</p>
        <p class="text-sm text-slate-500 mt-1">Track status from pending to delivered.</p>
    </a>
</div>
@endsection
