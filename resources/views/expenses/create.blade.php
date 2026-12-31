@extends('layouts.app')
@section('title', __('Add expense'))
@section('content')
<div class="max-w-3xl mx-auto"><div class="mb-7"><a href="{{ route('expenses.index') }}" class="text-sm font-bold text-indigo-600">{{ __('← Expenses') }}</a><h1 class="text-3xl font-bold mt-3">{{ __('Add a new expense') }}</h1><p class="text-slate-500 mt-1">{{ __('Capture the details while they\'re fresh.') }}</p></div><div class="bg-white rounded-3xl border border-slate-200 shadow-soft p-6 sm:p-8"><form method="POST" action="{{ route('expenses.store') }}">@include('expenses._form')</form></div></div>
@endsection
