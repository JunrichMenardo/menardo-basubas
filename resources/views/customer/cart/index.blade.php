@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-4">Shopping Cart</h1>
<div class="space-y-3">
@forelse($items as $item)
    <div class="bg-white border border-slate-200 rounded-xl p-4">
        <div class="flex justify-between">
            <div>
                <p class="font-semibold">{{ $item->product->brand }} {{ $item->product->name }}</p>
                <p class="text-sm text-slate-500">Size: {{ $item->size ?: 'N/A' }}</p>
            </div>
            <p class="font-semibold">₱{{ number_format($item->product->price, 2) }}</p>
        </div>
        <div class="mt-2 flex gap-2">
            <form method="POST" action="{{ route('customer.cart.update', $item) }}" class="flex gap-2">@csrf @method('PATCH')
                <input type="number" min="1" name="quantity" value="{{ $item->quantity }}" class="border border-slate-300 rounded-lg px-2 py-1 w-20">
                <button class="px-3 py-1 border border-slate-300 rounded-lg hover:bg-slate-50">Update</button>
            </form>
            <form method="POST" action="{{ route('customer.cart.remove', $item) }}">@csrf @method('DELETE')<button class="px-3 py-1 border border-red-200 text-red-700 rounded-lg hover:bg-red-50">Remove</button></form>
        </div>
    </div>
@empty
    <p class="text-slate-600">Your cart is empty.</p>
@endforelse
</div>

<div class="mt-4 p-5 bg-white border border-slate-200 rounded-xl">
    <p class="mb-3 text-lg">Total: <strong>₱{{ number_format($total, 2) }}</strong></p>
    <form method="POST" action="{{ route('customer.checkout') }}" class="grid md:grid-cols-3 gap-2">
        @csrf
        <select name="payment_method" class="border border-slate-300 rounded-lg px-3 py-2" required>
            @foreach($paymentMethods as $method)
                <option value="{{ $method->code }}">{{ $method->name }}</option>
            @endforeach
        </select>
        <input name="notes" class="border border-slate-300 rounded-lg px-3 py-2" placeholder="Order note (optional)">
        <button class="px-3 py-2 bg-slate-900 text-white rounded-lg hover:bg-slate-800">Place Order</button>
    </form>
</div>
@endsection
