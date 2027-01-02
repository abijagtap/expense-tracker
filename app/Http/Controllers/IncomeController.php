<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Support\TableExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::user()->incomes()->latest('income_date')->latest('id');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('source', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
            });
        }
        if ($request->filled('category')) $query->where('category', $request->category);
        if ($request->filled('from')) $query->whereDate('income_date', '>=', $request->from);
        if ($request->filled('to')) $query->whereDate('income_date', '<=', $request->to);

        if ($request->filled('export')) {
            return TableExport::download($request->query('export'), 'incomes',
                ['Date', 'Source', 'Category', 'Payment', 'Amount', 'Notes'],
                $query->cursor()->map(fn ($row) => [
                    $row->income_date->toDateString(), $row->source, $row->category,
                    $row->payment_method ? __(ucwords(str_replace('_', ' ', $row->payment_method))) : '',
                    (float) $row->amount, $row->notes,
                ])
            );
        }

        $filteredTotal = (clone $query)->sum('amount');
        $incomes = $query->paginate(10)->withQueryString();
        $categories = Auth::user()->incomes()->whereNotNull('category')->where('category', '<>', '')->distinct()->orderBy('category')->pluck('category');

        return view('incomes.index', compact('incomes', 'categories', 'filteredTotal'));
    }

    public function create() { return view('incomes.create'); }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = Auth::id();
        Income::create($data);
        return redirect()->route('incomes.index')->with('success', __('Income added successfully.'));
    }

    public function edit(Income $income)
    {
        $this->authorizeIncome($income);
        return view('incomes.edit', compact('income'));
    }

    public function update(Request $request, Income $income)
    {
        $this->authorizeIncome($income);
        $income->update($this->validated($request));
        return redirect()->route('incomes.index')->with('success', __('Income updated successfully.'));
    }

    public function destroy(Income $income)
    {
        $this->authorizeIncome($income);
        $income->delete();
        return redirect()->route('incomes.index')->with('success', __('Income deleted.'));
    }

    private function validated(Request $request): array
    {
        if (is_string($request->amount)) {
            $request->merge(['amount' => strtr($request->amount, array_combine(
                mb_str_split('०१२३४५६७८९'), str_split('0123456789')
            ))]);
        }

        return $request->validate([
            'income_date' => ['required', 'date'],
            'source' => ['required', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:80'],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:9999999999.99'],
            'payment_method' => ['nullable', 'in:cash,upi,card,debit_card,credit_card,bank_transfer,other'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    private function authorizeIncome(Income $income): void
    {
        abort_unless($income->user_id === Auth::id(), 403);
    }
}
