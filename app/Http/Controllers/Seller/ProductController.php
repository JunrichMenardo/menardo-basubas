<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::where('seller_id', auth()->id())->latest()->paginate(10);

        return view('seller.products.index', compact('products'));
    }

    public function create(): View
    {
        return view('seller.products.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);
        $validated['seller_id'] = auth()->id();
        $validated['is_approved'] = false;
        $validated['sizes'] = $this->parseSizes($request->input('sizes'));
        $validated['image_url'] = $this->resolveImageUrl($request, $validated['image_url'] ?? null);

        Product::create($validated);

        return redirect()->route('seller.products.index')->with('success', 'Product submitted for admin approval.');
    }

    public function edit(Product $product): View
    {
        abort_unless($product->seller_id === auth()->id(), 403);

        return view('seller.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->seller_id === auth()->id(), 403);

        $validated = $this->validated($request);
        $validated['sizes'] = $this->parseSizes($request->input('sizes'));
        $validated['is_approved'] = false;
        $validated['image_url'] = $this->resolveImageUrl($request, $validated['image_url'] ?? $product->image_url, $product->image_url);

        $product->update($validated);

        return redirect()->route('seller.products.index')->with('success', 'Product updated and queued for re-approval.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        abort_unless($product->seller_id === auth()->id(), 403);

        $product->delete();

        return back()->with('success', 'Product deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'brand' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:150'],
            'model' => ['nullable', 'string', 'max:150'],
            'color' => ['nullable', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'image_url' => ['nullable', 'url'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    private function resolveImageUrl(Request $request, ?string $validatedImageUrl, ?string $existingImageUrl = null): ?string
    {
        if ($request->hasFile('photo')) {
            if ($existingImageUrl && str_starts_with($existingImageUrl, '/storage/products/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $existingImageUrl));
            }

            $path = $request->file('photo')->store('products', 'public');

            return '/storage/'.$path;
        }

        return $validatedImageUrl;
    }

    private function parseSizes(?string $sizes): array
    {
        if (! $sizes) {
            return [];
        }

        return collect(explode(',', $sizes))
            ->map(fn ($size) => trim($size))
            ->filter()
            ->values()
            ->all();
    }
}
