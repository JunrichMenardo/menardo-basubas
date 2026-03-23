@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-7 rounded-2xl border border-slate-200 shadow-sm">
    <h1 class="text-2xl font-bold mb-1">Create your ShoeHub account</h1>
    <p class="text-sm text-slate-500 mb-5">Register as a customer or seller to start using the platform.</p>
    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf
        <input type="text" name="name" placeholder="Full name" class="w-full border border-slate-300 rounded-lg px-3 py-2.5" value="{{ old('name') }}" required>
        <input type="email" name="email" placeholder="Email" class="w-full border border-slate-300 rounded-lg px-3 py-2.5" value="{{ old('email') }}" required>
        <select name="role" class="w-full border border-slate-300 rounded-lg px-3 py-2.5" required>
            <option value="customer">Customer</option>
            <option value="seller">Seller</option>
        </select>
        <input type="password" name="password" placeholder="Password" class="w-full border border-slate-300 rounded-lg px-3 py-2.5" required>
        <input type="password" name="password_confirmation" placeholder="Confirm password" class="w-full border border-slate-300 rounded-lg px-3 py-2.5" required>
        <button class="w-full bg-slate-900 text-white rounded-lg px-3 py-2.5 hover:bg-slate-800">Register</button>
    </form>
    <p class="text-sm text-slate-500 mt-4">Already registered? <a class="text-slate-900 underline" href="{{ route('login') }}">Sign in</a>.</p>
</div>
@endsection
