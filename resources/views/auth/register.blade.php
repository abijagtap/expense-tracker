@extends('layouts.guest')
@section('title', __('Create account'))
@section('content')
<div class="glass rounded-3xl border border-white/70 shadow-2xl shadow-slate-900/10 p-7 sm:p-9">
    <p class="text-xs font-bold uppercase tracking-[.2em] text-indigo-600">{{ __('Get started') }}</p>
    <h2 class="text-3xl font-bold mt-2 text-slate-950">{{ __('Create your account') }}</h2>
    <p class="text-sm text-slate-500 mt-2">{{ __('Start tracking every rupee with clarity.') }}</p>
    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">@csrf
        <div><label class="field-label">{{ __('Full name') }}</label><input name="name" value="{{ old('name') }}" required class="field" placeholder="{{ __('John Doe') }}"></div>
        <div class="grid sm:grid-cols-2 gap-4"><div><label class="field-label">{{ __('Contact') }}</label><input name="contact" value="{{ old('contact') }}" class="field" placeholder="9876543210"></div><div><label class="field-label">{{ __('Gender') }}</label><select name="gender" required class="field"><option value="">{{ __('Select') }}</option><option value="male" @selected(old('gender')==='male')>{{ __('Male') }}</option><option value="female" @selected(old('gender')==='female')>{{ __('Female') }}</option><option value="other" @selected(old('gender')==='other')>{{ __('Other') }}</option></select></div></div>
        <div><label class="field-label">{{ __('Email address') }}</label><input type="email" name="email" value="{{ old('email') }}" required class="field" placeholder="you@example.com"></div>
        <div class="grid sm:grid-cols-2 gap-4"><div><label class="field-label">{{ __('Password') }}</label><input type="password" name="password" required class="field" placeholder="{{ __('Min. 8 characters') }}"></div><div><label class="field-label">{{ __('Confirm password') }}</label><input type="password" name="password_confirmation" required class="field" placeholder="{{ __('Repeat password') }}"></div></div>
        <button class="w-full rounded-2xl bg-slate-950 text-white py-3.5 font-bold hover:bg-indigo-700 transition shadow-lg shadow-slate-900/10 mt-1">{{ __('Create account') }}</button>
    </form>
    <p class="text-sm text-center text-slate-500 mt-6">{{ __('Already registered?') }} <a href="{{ route('login') }}" class="font-bold text-indigo-600">{{ __('Sign in') }}</a></p>
</div>
<style>.field-label{display:block;font-size:.8rem;font-weight:700;color:#475569;margin-bottom:.4rem}.field{width:100%;border:1px solid #e2e8f0;border-radius:1rem;padding:.72rem .9rem;outline:0;background:rgba(255,255,255,.9);transition:.2s}.field:focus{border-color:#818cf8;box-shadow:0 0 0 4px rgba(99,102,241,.1)}</style>
@endsection
