@extends('layouts.app')

@section('content')
@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    <div
        id="product-catalog-react"
        data-props='@json([
            "products" => $products->items(),
            "brands" => $brands,
            "categories" => $categories,
            "filters" => [
                "q" => request("q"),
                "brand" => request("brand"),
                "category" => request("category"),
                "min_price" => request("min_price"),
                "max_price" => request("max_price"),
            ],
        ])'
    ></div>
@else
    <h1 class="text-3xl font-bold mb-1">Shoe Listings</h1>
    <p class="text-slate-600 mb-5">Find your next pair using dynamic filters and real-time stock.</p>

    <form method="GET" class="grid md:grid-cols-6 gap-2 mb-6 bg-white border border-slate-200 rounded-xl p-4">
        <input name="q" value="{{ request('q') }}" placeholder="Search by name, brand, or model" class="border border-slate-300 rounded-lg px-3 py-2 md:col-span-2">
        <select name="brand" class="border border-slate-300 rounded-lg px-3 py-2">
            <option value="">All brands</option>
            @foreach ($brands as $brand)
                <option value="{{ $brand }}" @selected(request('brand') === $brand)>{{ $brand }}</option>
            @endforeach
        </select>
        <select name="category" class="border border-slate-300 rounded-lg px-3 py-2">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
            @endforeach
        </select>
        <input name="min_price" value="{{ request('min_price') }}" placeholder="Min price" class="border border-slate-300 rounded-lg px-3 py-2">
        <input name="max_price" value="{{ request('max_price') }}" placeholder="Max price" class="border border-slate-300 rounded-lg px-3 py-2">
        <button class="md:col-span-6 px-3 py-2.5 bg-slate-900 text-white rounded-lg hover:bg-slate-800">Apply Filters</button>
    </form>

    <div class="grid md:grid-cols-3 gap-4">
        @forelse ($products as $product)
            <article class="bg-white border border-slate-200 rounded-xl p-5 hover:shadow-sm">
                @if($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-44 object-cover rounded-lg mb-3 border border-slate-200">
                @endif
                <h2 class="font-semibold text-lg">{{ $product->brand }} {{ $product->name }}</h2>
                <p class="text-sm text-slate-500">{{ $product->category }} • Stock: {{ $product->stock }}</p>
                <p class="font-bold mt-2 text-slate-900">₱{{ number_format($product->price, 2) }}</p>
                <div class="mt-3 flex gap-2">
                    <a href="{{ route('customer.products.show', $product) }}" class="px-3 py-1.5 border border-slate-300 rounded-lg hover:bg-slate-50">Details</a>
                    <form method="POST" action="{{ route('customer.favorites.toggle', $product) }}">@csrf<button class="px-3 py-1.5 border border-slate-300 rounded-lg hover:bg-slate-50">Favorite</button></form>
                </div>
            </article>
        @empty
            <p class="text-slate-600">No products found.</p>
        @endforelse
    </div>
@endif

<div class="mt-4">{{ $products->links() }}</div>
@endsection
