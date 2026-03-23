<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $items = CartItem::with('product')->where('user_id', auth()->id())->get();
        $total = $items->sum(fn ($item) => $item->quantity * ($item->product->price ?? 0));
        $paymentMethods = PaymentMethod::where('is_enabled', true)->get();

        return view('customer.cart.index', compact('items', 'total', 'paymentMethods'));
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'size' => ['nullable', 'string', 'max:20'],
        ]);

        abort_if(! $product->is_approved || ! $product->is_active, 403, 'Product unavailable.');

        $item = CartItem::firstOrNew([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'size' => $validated['size'] ?? null,
        ]);

        $item->quantity = ($item->exists ? $item->quantity : 0) + $validated['quantity'];
        $item->save();

        return redirect()->route('customer.cart.index')->with('success', 'Item added to cart.');
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cartItem->update(['quantity' => $validated['quantity']]);

        return back()->with('success', 'Cart updated.');
    }

    public function remove(CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->user_id === auth()->id(), 403);

        $cartItem->delete();

        return back()->with('success', 'Item removed.');
    }

    public function checkout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'payment_method' => ['required', 'string'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $items = CartItem::with('product')->where('user_id', auth()->id())->get();

        if ($items->isEmpty()) {
            return back()->withErrors(['cart' => 'Cart is empty.']);
        }

        DB::transaction(function () use ($items, $validated) {
            $total = $items->sum(fn ($item) => $item->quantity * $item->product->price);

            $order = Order::create([
                'user_id' => auth()->id(),
                'status' => 'pending',
                'payment_method' => $validated['payment_method'],
                'total_amount' => $total,
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($items as $item) {
                if ($item->quantity > $item->product->stock) {
                    abort(422, 'Insufficient stock for '.$item->product->name);
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'seller_id' => $item->product->seller_id,
                    'size' => $item->size,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->product->price,
                    'subtotal' => $item->quantity * $item->product->price,
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            CartItem::where('user_id', auth()->id())->delete();
        });

        return redirect()->route('customer.orders.index')->with('success', 'Order placed successfully.');
    }
}
