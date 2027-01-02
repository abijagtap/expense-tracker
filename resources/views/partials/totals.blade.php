<div class="grid sm:grid-cols-3 gap-4 mb-7">
    @foreach([
        ['incomes.index', 'Income', $received, 'bg-[#0F766E] text-white'],
        ['expenses.index', 'Expenses', $spent, 'bg-[#800020] text-white'],
        ['balance', 'Balance', $closing, 'bg-indigo-700 text-white'],
    ] as [$target, $label, $value, $color])
        <a href="{{ route($target, request()->only('from','to')) }}" class="{{ $color }} rounded-3xl p-5 shadow-soft hover:brightness-95 transition flex flex-wrap justify-between items-center sm:block gap-2">
            <p class="text-sm font-semibold">{{ __($label) }}</p>
            <p class="text-2xl font-bold sm:mt-2 break-all tabular-nums">₹{{ number_format($value / 100, 2) }}</p>
        </a>
    @endforeach
</div>
