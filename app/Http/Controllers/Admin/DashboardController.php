<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'usersCount' => User::count(),
            'productsCount' => Product::count(),
            'ordersCount' => Order::count(),
            'pendingApprovals' => Product::where('is_approved', false)->count(),
        ]);
    }
}
