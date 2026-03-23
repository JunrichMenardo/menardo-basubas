<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $sellerId = auth()->id();

        return view('seller.dashboard', [
            'productCount' => Product::where('seller_id', $sellerId)->count(),
            'pendingOrders' => OrderItem::where('seller_id', $sellerId)
                ->whereHas('order', fn ($q) => $q->where('status', 'pending'))
                ->count(),
        ]);
    }
}
