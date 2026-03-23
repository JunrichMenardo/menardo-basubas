@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-4">Favorite Shoes</h1>
<div class="space-y-3">
@forelse($favorites as $favorite)
    <div class="bg-white border border-slate-200 rounded-xl p-4 flex justify-between items-center">
        <div>
            <p class="font-semibold">{{ $favorite->product?->brand }} {{ $favorite->product?->name }}</p>
            <p class="text-sm text-slate-500">₱{{ number_format($favorite->product?->price ?? 0, 2) }}</p>
        </div>
        @if($favorite->product)
        <a href="{{ route('customer.products.show', $favorite->product) }}" class="px-3 py-1.5 border border-slate-300 rounded-lg hover:bg-slate-50">View</a>
        @endif
    </div>
@empty
    <p class="text-slate-600">No favorites yet.</p>
@endforelse
</div>
<div class="mt-4">{{ $favorites->links() }}</div>
@endsection
