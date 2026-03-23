@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-4">My Orders</h1>
<div class="space-y-3">
@forelse($orders as $order)
    <div class="bg-white border border-slate-200 rounded-xl p-4 flex justify-between items-center">
        <div>
            <p class="font-semibold">Order #{{ $order->id }}</p>
            <p class="text-sm text-slate-500">Status: {{ strtoupper(str_replace('_', ' ', $order->status)) }} • Payment: {{ strtoupper($order->payment_method) }}</p>
        </div>
        <div class="text-right">
            <p class="font-bold">₱{{ number_format($order->total_amount, 2) }}</p>
            <a href="{{ route('customer.orders.show', $order) }}" class="text-sm text-slate-800 underline">View</a>
        </div>
    </div>
@empty
    <p class="text-slate-600">No orders yet.</p>
@endforelse
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
