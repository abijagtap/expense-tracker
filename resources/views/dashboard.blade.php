@extends('layouts.app')
@php use Illuminate\Support\Str; @endphp
@section('title', __('Dashboard'))
@section('content')
<div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5 mb-8">
    <div><p class="text-sm text-slate-500">{{ now()->translatedFormat('l, d F Y') }}</p><h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-950 mt-1">{{ __('Good to see you,') }} {{ Str::before(auth()->user()->name, ' ') }}.</h1><p class="text-slate-500 mt-2">{{ __('All-time totals') }}</p></div>
    <div class="grid grid-cols-2 gap-2 md:flex md:flex-wrap">
    <a href="{{ route('incomes.create') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-emerald-700 text-white px-2 sm:px-5 py-3 text-sm font-bold shadow-lg hover:bg-indigo-700 transition">@include('partials.icon',['name'=>'plus','class'=>'w-5 h-5']) {{ __('Add income') }}</a>
    <a href="{{ route('expenses.create') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-slate-950 text-white px-2 sm:px-5 py-3 text-sm font-bold shadow-lg hover:bg-indigo-700 transition">@include('partials.icon',['name'=>'plus','class'=>'w-5 h-5']) {{ __('Add expense') }}</a>
    </div>
</div>
@include('partials.totals')
<div class="grid sm:grid-cols-2 gap-3 mb-6">
    @foreach([['incomes.index', 'Income', $monthIncome], ['expenses.index', 'Expenses', $monthExpenses]] as [$target, $label, $summary])
        <a href="{{ route($target, $period) }}" class="flex items-center justify-between flex-wrap gap-2 rounded-2xl bg-white border border-slate-200 px-5 py-4 hover:border-indigo-400">
            <span class="font-semibold text-sm">{{ __($label) }} · {{ __('This month') }} ({{ $summary->entries }})</span>
            <strong class="font-bold text-lg tabular-nums">₹{{ number_format($summary->total ?? 0, 2) }}</strong>
        </a>
    @endforeach
</div>
<div class="bg-white rounded-3xl border border-slate-200 shadow-soft overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between"><div><h2 class="font-bold text-lg">{{ __('Recent expenses') }}</h2><p class="text-xs text-slate-400 mt-1">{{ __('Your latest spending activity') }}</p></div><a href="{{ route('expenses.index') }}" class="text-sm font-bold text-indigo-600">{{ __('View all') }}</a></div>
    @if($recentExpenses->isEmpty())<div class="p-10 text-center"><div class="mx-auto h-14 w-14 rounded-2xl bg-slate-100 grid place-items-center text-slate-500">₹</div><p class="font-bold mt-4">{{ __('No expenses yet') }}</p><p class="text-sm text-slate-500 mt-1">{{ __('Add your first expense to start tracking.') }}</p></div>
    @else
    <div class="divide-y divide-slate-100">@foreach($recentExpenses as $expense)<div class="px-6 py-4 flex items-center justify-between gap-4"><div class="flex items-center gap-3 min-w-0"><div class="h-10 w-10 rounded-xl bg-indigo-50 text-indigo-600 grid place-items-center font-bold">{{ mb_strtoupper(mb_substr($expense->item,0,1)) }}</div><div class="min-w-0"><p class="font-semibold truncate">{{ $expense->item }}</p><p class="text-xs text-slate-400">{{ $expense->expense_date->translatedFormat('d M Y') }} @if($expense->category) · {{ $expense->category }} @endif</p></div></div><p class="font-bold whitespace-nowrap">₹{{ number_format($expense->price,2) }}</p></div>@endforeach</div>
    @endif
</div>
@endsection
