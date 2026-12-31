@extends('layouts.guest')
@section('title', __('Forgot password'))
@section('content')
<div class="glass rounded-3xl border border-white/70 shadow-2xl shadow-slate-900/10 p-7 sm:p-9">
    <div class="h-12 w-12 rounded-2xl bg-indigo-50 text-indigo-600 grid place-items-center mb-6">@include('partials.icon',['name'=>'lock','class'=>'w-6 h-6'])</div>
    <h2 class="text-3xl font-bold text-slate-950">{{ __('Forgot your password?') }}</h2><p class="text-sm text-slate-500 mt-2 leading-6">{{ __('Enter your email and we\'ll send you a secure reset link.') }}</p>
    <form method="POST" action="{{ route('password.email') }}" class="mt-7 space-y-5">@csrf
        <div><label class="field-label">{{ __('Email address') }}</label><input type="email" name="email" value="{{ old('email') }}" required autofocus class="field" placeholder="you@example.com"></div>
        <button class="w-full rounded-2xl bg-slate-950 text-white py-3.5 font-bold hover:bg-indigo-700 transition">{{ __('Send reset link') }}</button>
    </form>
    <p class="text-sm text-center text-slate-500 mt-7"><a href="{{ route('login') }}" class="font-bold text-indigo-600">{{ __('← Back to sign in') }}</a></p>
</div>
<style>.field-label{display:block;font-size:.8rem;font-weight:700;color:#475569;margin-bottom:.45rem}.field{width:100%;border:1px solid #e2e8f0;border-radius:1rem;padding:.8rem .95rem;outline:0}.field:focus{border-color:#818cf8;box-shadow:0 0 0 4px rgba(99,102,241,.1)}</style>
@endsection
