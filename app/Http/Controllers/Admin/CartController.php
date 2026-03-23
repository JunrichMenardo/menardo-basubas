<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $carts = CartItem::with('user', 'product')->latest()->paginate(20);

        return view('admin.carts.index', compact('carts'));
    }

    public function clearUser(int $userId): RedirectResponse
    {
        CartItem::where('user_id', $userId)->delete();

        return back()->with('success', 'User cart cleared.');
    }
}
