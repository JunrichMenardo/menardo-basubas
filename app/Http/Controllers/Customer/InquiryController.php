<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        Inquiry::create([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'seller_id' => $product->seller_id,
            'message' => $validated['message'],
        ]);

        return back()->with('success', 'Inquiry sent to seller.');
    }
}
