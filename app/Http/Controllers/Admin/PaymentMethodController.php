<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentMethodController extends Controller
{
    public function index(): View
    {
        $methods = PaymentMethod::latest()->get();

        return view('admin.payments.index', compact('methods'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:50', 'unique:payment_methods,code'],
        ]);

        PaymentMethod::create([
            ...$validated,
            'is_enabled' => true,
        ]);

        return back()->with('success', 'Payment method added.');
    }

    public function toggle(PaymentMethod $paymentMethod): RedirectResponse
    {
        $paymentMethod->update(['is_enabled' => ! $paymentMethod->is_enabled]);

        return back()->with('success', 'Payment method updated.');
    }
}
