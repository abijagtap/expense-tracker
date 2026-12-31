@extends('layouts.guest')
@section('title', __('Reset password'))
@section('content')
<div class="glass rounded-3xl border border-white/70 shadow-2xl shadow-slate-900/10 p-7 sm:p-9">
    <p class="text-xs font-bold uppercase tracking-[.2em] text-indigo-600">{{ __('Secure reset') }}</p><h2 class="text-3xl font-bold mt-2">{{ __('Choose a new password') }}</h2><p class="text-sm text-slate-500 mt-2">{{ __('Use at least 8 characters and keep it unique.') }}</p>
    <form method="POST" action="{{ route('password.update') }}" class="mt-7 space-y-5">@csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div><label class="field-label">{{ __('Email address') }}</label><input type="email" name="email" value="{{ old('email',$email) }}" required class="field"></div>
        <div><label class="field-label">{{ __('New password') }}</label><input type="password" name="password" required class="field"></div>
        <div><label class="field-label">{{ __('Confirm new password') }}</label><input type="password" name="password_confirmation" required class="field"></div>
        <button class="w-full rounded-2xl bg-slate-950 text-white py-3.5 font-bold hover:bg-indigo-700 transition">{{ __('Reset password') }}</button>
    </form>
</div>
<style>.field-label{display:block;font-size:.8rem;font-weight:700;color:#475569;margin-bottom:.45rem}.field{width:100%;border:1px solid #e2e8f0;border-radius:1rem;padding:.8rem .95rem;outline:0}.field:focus{border-color:#818cf8;box-shadow:0 0 0 4px rgba(99,102,241,.1)}</style>
@endsection
