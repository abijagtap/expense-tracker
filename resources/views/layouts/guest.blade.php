<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.pwa')
    <title>@yield('title', 'Welcome') · ExpenseFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>body{font-family:'DM Sans',sans-serif}h1,h2,h3,.brand{font-family:'Space Grotesk',sans-serif}.mesh{background:radial-gradient(circle at 10% 20%,rgba(99,102,241,.22),transparent 30%),radial-gradient(circle at 90% 10%,rgba(14,165,233,.18),transparent 30%),radial-gradient(circle at 80% 90%,rgba(168,85,247,.12),transparent 30%),#f8fafc}.glass{background:rgba(255,255,255,.8);backdrop-filter:blur(18px)}</style>
</head>
<body class="mesh min-h-screen">
<div class="min-h-screen lg:grid lg:grid-cols-2">
    <section class="hidden lg:flex relative overflow-hidden bg-slate-950 text-white p-12 xl:p-20 items-center">
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-indigo-500/20 blur-3xl"></div><div class="absolute -bottom-28 -left-20 w-96 h-96 rounded-full bg-sky-500/20 blur-3xl"></div>
        <div class="relative max-w-xl">
            <div class="brand flex items-center gap-3 mb-16"><span class="h-11 w-11 rounded-2xl bg-white text-slate-950 grid place-items-center font-bold text-xl">₹</span><span class="text-xl font-bold">Expense<span class="text-indigo-300">Flow</span></span></div>
            <p class="text-indigo-300 font-bold uppercase tracking-[.25em] text-xs mb-5">{{ __('Personal finance, simplified') }}</p>
            <h1 class="text-5xl xl:text-6xl font-bold leading-[1.02] tracking-tight">{{ __('Know where your money goes.') }}</h1>
            <p class="mt-7 text-lg text-slate-300 leading-8 max-w-lg">{{ __('Track everyday spending, understand your habits, and keep your personal finances beautifully organized.') }}</p>
            <div class="mt-12 grid grid-cols-3 gap-3">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-4"><p class="text-2xl font-bold">01</p><p class="text-xs text-slate-400 mt-1">{{ __('Add expenses') }}</p></div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-4"><p class="text-2xl font-bold">02</p><p class="text-xs text-slate-400 mt-1">{{ __('Track totals') }}</p></div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-4"><p class="text-2xl font-bold">03</p><p class="text-xs text-slate-400 mt-1">{{ __('Stay in control') }}</p></div>
            </div>
        </div>
    </section>
    <main class="flex items-center justify-center p-5 sm:p-8">
        <div class="w-full max-w-md">
            <div class="flex justify-end mb-4">@include('partials.language')</div>
            <div class="lg:hidden text-center mb-8"><a href="{{ route('login') }}" class="brand text-2xl font-bold">Expense<span class="text-indigo-600">Flow</span></a></div>
            @include('partials.install')
            @if(session('success'))<div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 text-emerald-800 px-4 py-3 text-sm font-medium">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 text-rose-800 px-4 py-3 text-sm"><ul class="list-disc pl-5 space-y-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @yield('content')
        </div>
    </main>
</div>
@include('partials.password-toggle')
</body></html>
