@php
    $balancePage = $module === 'balance';
    $routeName = $balancePage ? 'balance' : $module.'.index';
    $ranges = [
        'All time' => [],
        'Today' => [today(), today()],
        'This month' => [today()->startOfMonth(), today()->endOfMonth()],
        'Last month' => [today()->subMonthNoOverflow()->startOfMonth(), today()->subMonthNoOverflow()->endOfMonth()],
        'This year' => [today()->startOfYear(), today()->endOfYear()],
    ];
    $field = 'block mt-1 w-full min-w-0 rounded-xl border border-slate-200 bg-white p-3 text-base md:text-sm font-normal text-slate-900 focus:ring-2 focus:ring-indigo-300';
@endphp
<section class="bg-white border border-slate-200 rounded-3xl shadow-soft p-4 sm:p-5 mb-5 flex flex-wrap items-center gap-x-2 gap-y-4">
    <button type="button" class="md:hidden rounded-xl bg-slate-900 text-white px-4 py-3 text-sm font-bold"
            aria-expanded="false" aria-controls="ledger-filters"
            onclick="this.setAttribute('aria-expanded', !document.getElementById('ledger-filters').classList.toggle('hidden'))">
        {{ __('Filters') }} <span aria-hidden="true">⌄</span>
    </button>
    <div id="ledger-filters" class="hidden md:contents w-full min-w-0">
        <div class="flex flex-wrap gap-2 mb-4 md:mb-0 w-full">
            @foreach($ranges as $label => $dates)
                @php
                    $range = $dates ? ['from'=>$dates[0]->toDateString(), 'to'=>$dates[1]->toDateString()] : [];
                    $active = request('from') === ($range['from'] ?? null) && request('to') === ($range['to'] ?? null);
                @endphp
                <a href="{{ route($routeName, $range + ($balancePage ? [] : request()->only('search','category'))) }}"
                   @if($active) aria-current="true" @endif
                   class="rounded-full border px-3 py-2 text-xs font-semibold {{ $active ? 'bg-indigo-700 border-indigo-700 text-white' : 'border-slate-200 text-slate-700 hover:bg-indigo-50' }}">
                    {{ __($label) }}
                </a>
            @endforeach
        </div>
        <form method="GET" action="{{ route($routeName) }}" class="md:contents text-sm font-bold text-slate-600">
            <div class="w-full grid grid-cols-1 md:grid-cols-2 {{ $balancePage ? '' : 'xl:grid-cols-4' }} gap-3">
                @unless($balancePage)
                    <label class="min-w-0">{{ __('Search') }}
                        <input name="search" value="{{ request('search') }}" class="{{ $field }}"
                               placeholder="{{ __($module === 'incomes' ? 'Search source or notes...' : 'Search item or notes...') }}">
                    </label>
                    <label class="min-w-0">{{ __('Category') }}
                        <select name="category" class="{{ $field }}">
                            <option value="">{{ __('All categories') }}</option>
                            @foreach($categories as $category)
                                <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </label>
                @endunless
                @foreach(['from'=>'From', 'to'=>'To'] as $key=>$label)
                    <label class="min-w-0">{{ __($label) }}
                        <input type="date" name="{{ $key }}" value="{{ request($key) }}" class="{{ $field }}">
                    </label>
                @endforeach
            </div>
            <div class="flex flex-wrap gap-2 mt-4 md:mt-0">
                <button class="px-5 py-3 rounded-xl bg-slate-900 text-white">{{ __('Apply filters') }}</button>
                <a href="{{ route($routeName) }}" class="px-5 py-3 rounded-xl border border-slate-200">{{ __('Clear') }}</a>
            </div>
        </form>
    </div>
    <span class="ml-auto text-sm text-slate-500 text-right">
        {{ $balancePage ? __('Filtered balance:') : __('Filtered total:') }}
        <strong class="text-slate-900 inline-block">₹{{ number_format($balancePage ? $closing / 100 : $filteredTotal, 2) }}</strong>
    </span>
</section>
