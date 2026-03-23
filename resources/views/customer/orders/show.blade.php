@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-2">Order #{{ $order->id }}</h1>
<p class="mb-4 text-slate-600">Status: <strong>{{ strtoupper(str_replace('_', ' ', $order->status)) }}</strong></p>
<div class="bg-white border border-slate-200 rounded-xl p-4">
    @foreach($order->items as $item)
        <div class="py-2 border-b border-slate-100 last:border-b-0 flex justify-between">
            <span>{{ $item->product->name }} (x{{ $item->quantity }})</span>
            <span class="font-medium">₱{{ number_format($item->subtotal, 2) }}</span>
        </div>
    @endforeach
</div>
<p class="mt-4 text-lg font-bold">Total: ₱{{ number_format($order->total_amount, 2) }}</p>
@endsection
