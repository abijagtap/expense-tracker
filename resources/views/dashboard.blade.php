@extends('layouts.app')
@php use Illuminate\Support\Str; @endphp
@section('title','Dashboard')
@section('content')
<div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5 mb-8">
    <div><p class="text-sm text-slate-500">{{ now()->format('l, d F Y') }}</p><h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-950 mt-1">Good to see you, {{ Str::before(auth()->user()->name, ' ') }}.</h1><p class="text-slate-500 mt-2">Here's a clear view of your spending.</p></div>
    <a href="{{ route('expenses.create') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-slate-950 text-white px-5 py-3 font-bold shadow-lg hover:bg-indigo-700 transition">@include('partials.icon',['name'=>'plus','class'=>'w-5 h-5']) Add expense</a>
</div>
<div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4 mb-7">
    <div class="rounded-3xl bg-slate-950 text-white p-6 shadow-soft"><p class="text-sm text-slate-400 font-medium">This month</p><p class="text-3xl font-bold mt-3">₹{{ number_format($monthTotal,2) }}</p><p class="text-xs text-slate-500 mt-2">{{ $monthCount }} {{ Str::plural('expense',$monthCount) }} recorded</p></div>
    <div class="rounded-3xl bg-white border border-slate-200 p-6 shadow-soft"><p class="text-sm text-slate-500 font-medium">All-time spending</p><p class="text-3xl font-bold mt-3 text-slate-950">₹{{ number_format($allTotal,2) }}</p><p class="text-xs text-slate-400 mt-2">Across all recorded expenses</p></div>
    <div class="rounded-3xl bg-gradient-to-br from-indigo-600 to-sky-500 text-white p-6 shadow-soft sm:col-span-2 xl:col-span-1"><p class="text-sm text-white/70 font-medium">Quick action</p><a href="{{ route('expenses.index') }}" class="flex items-center justify-between mt-3"><span class="text-xl font-bold">View expense history</span>@include('partials.icon',['name'=>'arrow','class'=>'w-6 h-6'])</a><p class="text-xs text-white/70 mt-3">Search, filter and manage every entry.</p></div>
</div>
<div class="bg-white rounded-3xl border border-slate-200 shadow-soft overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between"><div><h2 class="font-bold text-lg">Recent expenses</h2><p class="text-xs text-slate-400 mt-1">Your latest spending activity</p></div><a href="{{ route('expenses.index') }}" class="text-sm font-bold text-indigo-600">View all</a></div>
    @if($recentExpenses->isEmpty())<div class="p-10 text-center"><div class="mx-auto h-14 w-14 rounded-2xl bg-slate-100 grid place-items-center text-slate-500">₹</div><p class="font-bold mt-4">No expenses yet</p><p class="text-sm text-slate-500 mt-1">Add your first expense to start tracking.</p></div>
    @else
    <div class="divide-y divide-slate-100">@foreach($recentExpenses as $expense)<div class="px-6 py-4 flex items-center justify-between gap-4"><div class="flex items-center gap-3 min-w-0"><div class="h-10 w-10 rounded-xl bg-indigo-50 text-indigo-600 grid place-items-center font-bold">{{ strtoupper(substr($expense->item,0,1)) }}</div><div class="min-w-0"><p class="font-semibold truncate">{{ $expense->item }}</p><p class="text-xs text-slate-400">{{ $expense->expense_date->format('d M Y') }} @if($expense->category) · {{ $expense->category }} @endif</p></div></div><p class="font-bold whitespace-nowrap">₹{{ number_format($expense->price,2) }}</p></div>@endforeach</div>
    @endif
</div>
@endsection
