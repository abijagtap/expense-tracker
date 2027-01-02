@extends('layouts.app')
@section('title', __('Edit income'))
@section('content')
<div class="max-w-3xl mx-auto"><div class="mb-7"><a href="{{ route('incomes.index') }}" class="text-sm font-bold text-indigo-600">{{ __('← Income') }}</a><h1 class="text-3xl font-bold mt-3">{{ __('Edit income') }}</h1><p class="text-slate-500 mt-1">{{ __('Update the details for this income.') }}</p></div><div class="bg-white rounded-3xl border border-slate-200 shadow-soft p-6 sm:p-8"><form method="POST" action="{{ route('incomes.update',$income) }}">@method('PUT') @include('incomes._form')</form></div></div>
@endsection
