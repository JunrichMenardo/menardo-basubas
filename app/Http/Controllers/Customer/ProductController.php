<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->where('is_approved', true)
            ->where('is_active', true)
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($inner) => $inner
                ->where('name', 'like', '%'.$request->q.'%')
                ->orWhere('brand', 'like', '%'.$request->q.'%')
                ->orWhere('model', 'like', '%'.$request->q.'%')))
            ->when($request->filled('brand'), fn ($q) => $q->where('brand', $request->brand))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('min_price'), fn ($q) => $q->where('price', '>=', $request->min_price))
            ->when($request->filled('max_price'), fn ($q) => $q->where('price', '<=', $request->max_price))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('customer.products.index', [
            'products' => $products,
            'brands' => Product::where('is_approved', true)->distinct()->pluck('brand')->filter()->values(),
            'categories' => Product::where('is_approved', true)->distinct()->pluck('category')->filter()->values(),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_approved && $product->is_active, 404);

        return view('customer.products.show', compact('product'));
    }
}
