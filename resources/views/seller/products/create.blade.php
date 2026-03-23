@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-4">Add Product</h1>
<form method="POST" action="{{ route('seller.products.store') }}" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-3 bg-white border border-slate-200 rounded-xl p-5">
    @csrf
    <input name="brand" value="{{ old('brand') }}" placeholder="Brand" class="border border-slate-300 rounded-lg px-3 py-2" required>
    <input name="name" value="{{ old('name') }}" placeholder="Name" class="border border-slate-300 rounded-lg px-3 py-2" required>
    <input name="model" value="{{ old('model') }}" placeholder="Model" class="border border-slate-300 rounded-lg px-3 py-2">
    <input name="color" value="{{ old('color') }}" placeholder="Color" class="border border-slate-300 rounded-lg px-3 py-2">
    <input name="category" value="{{ old('category') }}" placeholder="Category" class="border border-slate-300 rounded-lg px-3 py-2" required>
    <input name="sizes" value="{{ old('sizes') }}" placeholder="Sizes comma separated (e.g. 7,8,9)" class="border border-slate-300 rounded-lg px-3 py-2">
    <input type="number" step="0.01" name="price" value="{{ old('price') }}" placeholder="Price" class="border border-slate-300 rounded-lg px-3 py-2" required>
    <input type="number" name="stock" value="{{ old('stock') }}" placeholder="Stock" class="border border-slate-300 rounded-lg px-3 py-2" required>
    <input type="file" name="photo" accept="image/*" class="border border-slate-300 rounded-lg px-3 py-2 md:col-span-2">
    <input name="image_url" value="{{ old('image_url') }}" placeholder="Image URL (optional)" class="border border-slate-300 rounded-lg px-3 py-2 md:col-span-2">
    <textarea name="description" placeholder="Description" class="border border-slate-300 rounded-lg px-3 py-2 md:col-span-2">{{ old('description') }}</textarea>
    <button class="md:col-span-2 px-3 py-2 bg-slate-900 text-white rounded-lg hover:bg-slate-800">Submit Listing</button>
</form>
@endsection
