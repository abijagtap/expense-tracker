<form method="POST" action="{{ route('language') }}">
    @csrf
    <button type="submit" name="language" value="{{ app()->isLocale('mr') ? 'en' : 'mr' }}"
            class="rounded-xl bg-white border border-slate-200 px-3 py-2 text-sm font-bold text-indigo-700">
        @if(app()->isLocale('mr'))
            <span lang="en">English</span>
        @else
            <span lang="mr">मराठी</span>
        @endif
    </button>
</form>
