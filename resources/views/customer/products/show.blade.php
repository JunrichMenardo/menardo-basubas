@extends('layouts.app')

@section('content')
<div class="bg-white border border-slate-200 rounded-xl p-6 md:p-8">
    @if($product->image_url)
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full max-h-[420px] object-cover rounded-xl mb-5 border border-slate-200">
    @endif
    <h1 class="text-3xl font-bold">{{ $product->brand }} {{ $product->name }}</h1>
    <p class="text-sm text-slate-500 mb-3 mt-1">{{ $product->model }} • {{ $product->color }} • {{ $product->category }}</p>
    <p class="mb-3 text-slate-700">{{ $product->description ?: 'No additional description provided.' }}</p>
    <p class="font-bold text-2xl text-slate-900">₱{{ number_format($product->price, 2) }}</p>
    <p class="text-sm text-slate-600 mt-1">Stock: {{ $product->stock }}</p>

    <form method="POST" action="{{ route('customer.cart.add', $product) }}" class="mt-4 grid md:grid-cols-3 gap-2">
        @csrf
        <input name="size" placeholder="Size (optional)" class="border border-slate-300 rounded-lg px-3 py-2.5">
        <input type="number" name="quantity" value="1" min="1" class="border border-slate-300 rounded-lg px-3 py-2.5">
        <button class="px-3 py-2.5 bg-slate-900 text-white rounded-lg hover:bg-slate-800">Add to Cart</button>
    </form>

    <form method="POST" action="{{ route('customer.inquiries.store', $product) }}" class="mt-4 space-y-2">
        @csrf
        <textarea name="message" class="w-full border border-slate-300 rounded-lg px-3 py-2.5" placeholder="Ask about sizes, availability, or delivery..." required></textarea>
        <button class="px-3 py-2 border border-slate-300 rounded-lg hover:bg-slate-50">Send Inquiry</button>
    </form>
</div>
@endsection
