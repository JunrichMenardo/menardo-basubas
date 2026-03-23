<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orderIds = OrderItem::where('seller_id', auth()->id())->pluck('order_id')->unique();
        $orders = Order::with('user', 'items.product')->whereIn('id', $orderIds)->latest()->paginate(10);

        return view('seller.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:pending,processing,payment_received,shipped,delivered,cancelled'],
        ]);

        $hasSellerItems = $order->items()->where('seller_id', auth()->id())->exists();
        abort_unless($hasSellerItems, 403);

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Order status updated.');
    }
}
