@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-4">Edit Product</h1>
<form method="POST" action="{{ route('seller.products.update', $product) }}" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-3 bg-white border border-slate-200 rounded-xl p-5">
    @csrf @method('PUT')
    <input name="brand" value="{{ $product->brand }}" class="border border-slate-300 rounded-lg px-3 py-2" required>
    <input name="name" value="{{ $product->name }}" class="border border-slate-300 rounded-lg px-3 py-2" required>
    <input name="model" value="{{ $product->model }}" class="border border-slate-300 rounded-lg px-3 py-2">
    <input name="color" value="{{ $product->color }}" class="border border-slate-300 rounded-lg px-3 py-2">
    <input name="category" value="{{ $product->category }}" class="border border-slate-300 rounded-lg px-3 py-2" required>
    <input name="sizes" value="{{ implode(',', $product->sizes ?? []) }}" class="border border-slate-300 rounded-lg px-3 py-2">
    <input type="number" step="0.01" name="price" value="{{ $product->price }}" class="border border-slate-300 rounded-lg px-3 py-2" required>
    <input type="number" name="stock" value="{{ $product->stock }}" class="border border-slate-300 rounded-lg px-3 py-2" required>
    <input type="file" name="photo" accept="image/*" class="border border-slate-300 rounded-lg px-3 py-2 md:col-span-2">
    <input name="image_url" value="{{ $product->image_url }}" placeholder="Image URL (optional)" class="border border-slate-300 rounded-lg px-3 py-2 md:col-span-2">
    @if($product->image_url)
        <div class="md:col-span-2">
            <p class="text-sm text-slate-500 mb-2">Current image</p>
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-40 w-40 object-cover rounded-lg border border-slate-200">
        </div>
    @endif
    <textarea name="description" class="border border-slate-300 rounded-lg px-3 py-2 md:col-span-2">{{ $product->description }}</textarea>
    <button class="md:col-span-2 px-3 py-2 bg-slate-900 text-white rounded-lg hover:bg-slate-800">Save Changes</button>
</form>
@endsection
