<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.pwa')
    <title>@yield('title', 'ExpenseFlow') · ExpenseFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                boxShadow: { soft: '0 20px 60px -30px rgba(15, 23, 42, .28)' }
            }}
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        h1,h2,h3,.brand { font-family: 'Space Grotesk', sans-serif; }
        .mesh { background: radial-gradient(circle at 10% 10%, rgba(99,102,241,.14), transparent 30%), radial-gradient(circle at 90% 10%, rgba(14,165,233,.12), transparent 28%), #f8fafc; }
        .glass { background: rgba(255,255,255,.82); backdrop-filter: blur(18px); }
        .scrollbar::-webkit-scrollbar { height: 6px; width: 6px; }
        .scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
    </style>
</head>
<body class="mesh min-h-screen text-slate-800">
    <div class="min-h-screen lg:flex">
        <aside class="hidden lg:flex lg:w-64 xl:w-72 flex-col border-r border-slate-200/80 bg-white/75 backdrop-blur-xl p-5 sticky top-0 h-screen">
            <a href="{{ route('dashboard') }}" class="brand flex items-center gap-3 px-3 py-3 mb-8">
                <span class="h-10 w-10 rounded-2xl bg-slate-900 text-white grid place-items-center shadow-lg shadow-slate-900/15">₹</span>
                <span class="text-xl font-bold tracking-tight">Expense<span class="text-indigo-600">Flow</span></span>
            </a>
            <div class="mb-4 px-3">@include('partials.language')</div>
            <nav class="space-y-1.5">
                @php
                    $nav = [
                        ['dashboard', 'Dashboard', 'grid'],
                        ['incomes.index', 'Income', 'income'],
                        ['expenses.index', 'Expenses', 'receipt'],
                        ['balance', 'Balance', 'balance'],
                        ['profile.edit', 'Profile', 'user'],
                    ];
                @endphp

                @foreach($nav as [$route, $label, $icon])
                    <a href="{{ route($route) }}"
                    class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold transition {{ request()->routeIs($route) ? 'bg-slate-900 text-white shadow-lg shadow-slate-900/10' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        @include('partials.icon', ['name' => $icon, 'class' => 'w-5 h-5'])
                        {{ __($label) }}
                    </a>
                @endforeach

                <div class="pt-3 mt-3 border-t border-slate-200/80">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold text-slate-600 hover:bg-rose-50 hover:text-rose-600 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"/>
                            </svg>
                            {{ __('Logout') }}
                        </button>
                    </form>
                </div>
            </nav>

            <div class="mt-auto">
                <div class="rounded-2xl bg-gradient-to-br from-indigo-600 to-sky-500 text-white p-5 overflow-hidden relative">
                    <div class="absolute -right-8 -top-8 h-24 w-24 rounded-full bg-white/10"></div>
                    <p class="text-xs font-bold uppercase tracking-wider text-white/70">{{ __('Signed in as') }}</p>
                    <p class="font-semibold mt-1 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-white/70 truncate mt-0.5">{{ auth()->user()->email }}</p>
                </div>
            </div>
        </aside>

        <main class="flex-1 min-w-0 pb-24 lg:pb-0">
            <header class="lg:hidden sticky top-0 z-40 glass border-b border-slate-200/80 px-3 py-3 flex flex-wrap gap-2 items-center justify-between">
                <a href="{{ route('dashboard') }}" class="brand font-bold text-lg">Expense<span class="text-indigo-600">Flow</span></a>
                <div class="flex items-center gap-2"> @include('partials.language')
                    <a href="{{ route('profile.edit') }}" class="h-9 w-9 rounded-xl bg-slate-100 grid place-items-center text-slate-600">{{ mb_strtoupper(mb_substr(auth()->user()->name,0,1)) }}</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="h-9 px-3 rounded-xl bg-slate-900 text-white text-xs font-bold">{{ __('Logout') }}</button></form>
                </div>
            </header>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-7 lg:py-10">
                @include('partials.install')
                @if(session('success'))
                    <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 text-emerald-800 px-4 py-3 flex gap-3 items-start text-sm font-medium">
                        @include('partials.icon', ['name' => 'check', 'class' => 'w-5 h-5 shrink-0 mt-0.5'])
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 text-rose-800 px-4 py-3 text-sm">
                        <div class="font-bold mb-1">{{ __('Please check the following:') }}</div>
                        <ul class="list-disc pl-5 space-y-0.5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
                @yield('content')
            </div>
            <nav class="lg:hidden fixed inset-x-0 bottom-0 z-40 grid grid-cols-5 bg-white border-t border-slate-200 shadow-soft"
                 style="padding-bottom:env(safe-area-inset-bottom)">
                @foreach($nav as [$route, $label, $icon])
                    <a href="{{ route($route) }}" @if(request()->routeIs($route)) aria-current="page" @endif
                       class="flex flex-col items-center gap-1 py-3 text-center text-xs font-bold {{ request()->routeIs($route) ? 'text-indigo-700 bg-indigo-50' : 'text-slate-600' }}">
                        @include('partials.icon', ['name' => $icon])
                        {{ __($label) }}
                    </a>
                @endforeach
            </nav>
        </main>
    </div>
@include('partials.password-toggle')
</body>
</html>
