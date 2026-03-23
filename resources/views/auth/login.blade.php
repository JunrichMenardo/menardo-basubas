@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-7 rounded-2xl border border-slate-200 shadow-sm">
    <h1 class="text-2xl font-bold mb-1">Welcome back</h1>
    <p class="text-sm text-slate-500 mb-5">Sign in to continue to your ShoeHub dashboard.</p>
    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf
        <input type="email" name="email" placeholder="Email" class="w-full border border-slate-300 rounded-lg px-3 py-2.5" value="{{ old('email') }}" required>
        <input type="password" name="password" placeholder="Password" class="w-full border border-slate-300 rounded-lg px-3 py-2.5" required>
        <label class="text-sm flex items-center gap-2"><input type="checkbox" name="remember"> Remember me</label>
        <button class="w-full bg-slate-900 text-white rounded-lg px-3 py-2.5 hover:bg-slate-800">Sign in</button>
    </form>
    <p class="text-sm text-slate-500 mt-4">No account yet? <a class="text-slate-900 underline" href="{{ route('register') }}">Create one</a>.</p>
</div>
@endsection
