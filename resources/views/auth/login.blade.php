@extends('layouts.guest')
@section('title', __('Sign in'))
@section('content')
<div class="glass rounded-3xl border border-white/70 shadow-2xl shadow-slate-900/10 p-7 sm:p-9">
    <p class="text-xs font-bold uppercase tracking-[.2em] text-indigo-600">{{ __('Welcome back') }}</p>
    <h2 class="text-3xl font-bold mt-2 text-slate-950">{{ __('Sign in to ExpenseFlow') }}</h2>
    <p class="text-sm text-slate-500 mt-2">{{ __('Your spending dashboard is waiting.') }}</p>
    <form method="POST" action="{{ route('login') }}" class="mt-7 space-y-5">@csrf
        <div><label class="field-label">{{ __('Email address') }}</label><input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="field" placeholder="you@example.com"></div>
        <div><div class="flex justify-between items-center"><label class="field-label">{{ __('Password') }}</label><a href="{{ route('password.request') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">{{ __('Forgot password?') }}</a></div><input type="password" name="password" required autocomplete="current-password" class="field" placeholder="••••••••"></div>
        <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"> {{ __('Remember me') }}</label>
        <button class="w-full rounded-2xl bg-slate-950 text-white py-3.5 font-bold hover:bg-indigo-700 transition shadow-lg shadow-slate-900/10">{{ __('Sign in') }}</button>
    </form>
    <p class="text-sm text-center text-slate-500 mt-7">{{ __('Don\'t have an account?') }} <a href="{{ route('register') }}" class="font-bold text-indigo-600 hover:text-indigo-800">{{ __('Create one') }}</a></p>
</div>
<style>.field-label{display:block;font-size:.8rem;font-weight:700;color:#475569;margin-bottom:.45rem}.field{width:100%;border:1px solid #e2e8f0;border-radius:1rem;padding:.8rem .95rem;outline:0;background:rgba(255,255,255,.9);transition:.2s}.field:focus{border-color:#818cf8;box-shadow:0 0 0 4px rgba(99,102,241,.1)}</style>
@endsection
