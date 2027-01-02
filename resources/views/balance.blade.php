@extends('layouts.app')
@section('title', __('Balance'))
@section('content')
<div class="mb-7">
    <p class="text-sm text-slate-500">{{ __('Your personal ledger') }}</p>
    <h1 class="text-3xl sm:text-4xl font-bold mt-1">{{ __('Balance') }}</h1>
    <p class="text-slate-500 mt-2">{{ __('Track your income, expenses and remaining balance.') }}</p>
</div>
@include('partials.filters', ['module' => 'balance'])
@if(request()->filled('from'))
    <p class="mb-4 text-sm text-slate-600">
        {{ __('Opening balance') }} <strong class="text-slate-900">₹{{ number_format($opening / 100, 2) }}</strong>
    </p>
@endif
@include('partials.totals')
@include('partials.exports')
<div class="bg-white rounded-3xl shadow-soft overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-100"><tr>
                @foreach(['Date','Description','Amount','Running balance'] as $label)
                    <th class="p-4 {{ $loop->index >= 2 ? 'text-right' : '' }}">{{ __($label) }}</th>
                @endforeach
            </tr></thead>
            <tbody class="divide-y">
                @forelse($rows as $row)
                    <tr>
                        <td class="p-4 whitespace-nowrap">{{ $row->posted }}</td>
                        <td class="p-4 break-words">{{ $row->description }}</td>
                        <td class="p-4 text-right font-bold whitespace-nowrap {{ $row->credit ? 'text-emerald-700' : 'text-rose-700' }}">{{ $row->credit ? '+' : '−' }}₹{{ number_format(abs($row->paise)/100, 2) }}</td>
                        <td class="p-4 text-right whitespace-nowrap {{ $row->running < 0 ? 'text-rose-700' : '' }}">₹{{ number_format($row->running/100, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-8 text-center">{{ __('No transactions') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($rows->hasPages())
        <div class="p-4">{{ $rows->links() }}</div>
    @endif
</div>
@endsection
