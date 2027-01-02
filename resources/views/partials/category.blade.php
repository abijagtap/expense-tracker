@php
    $defaults = $type === 'incomes'
        ? ["Salary","Shop sales","Business","Freelance","Bonus","Commission","Interest","Dividends","Rent","Pension","Gift","Refund","Agriculture","Other"]
        : ["Food","Groceries","Travel","Fuel","Rent","Electricity","Bills","Mobile and internet","Healthcare","Education","Shopping","Household","Entertainment","Insurance","Loan EMI","Stock purchases","Wages","Repairs","Taxes","Other"];
    $used = auth()->user()->{$type}()->whereNotNull('category')->distinct()->pluck('category');
    $options = collect($defaults)->map(fn ($label) => __($label))->merge($used)->uniqueStrict();
@endphp
<div>
    <label for="category" class="field-label">{{ __('Category') }}</label>
    <input id="category" list="category-options" name="category" value="{{ old('category', $selected) }}"
           maxlength="80" class="field" autocomplete="off" placeholder="{{ __('Search or type a category') }}">
    <datalist id="category-options">
        @foreach($options as $option)
            <option value="{{ $option }}"></option>
        @endforeach
    </datalist>
</div>
