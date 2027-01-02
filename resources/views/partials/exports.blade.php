<div class="flex flex-wrap justify-end gap-2 mb-3">
    @foreach(['csv' => 'Export CSV', 'xlsx' => 'Export Excel'] as $format => $label)
        <a href="{{ request()->fullUrlWithQuery(['export' => $format]) }}" download
           class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-indigo-700 hover:bg-indigo-50">
            {{ __($label) }}
        </a>
    @endforeach
</div>
