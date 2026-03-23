<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(): View
    {
        $inquiries = Inquiry::with('user', 'product', 'seller')->latest()->paginate(15);

        return view('admin.inquiries.index', compact('inquiries'));
    }

    public function respond(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'admin_response' => ['required', 'string', 'max:1000'],
        ]);

        $inquiry->update($validated);

        return back()->with('success', 'Inquiry response saved.');
    }
}
