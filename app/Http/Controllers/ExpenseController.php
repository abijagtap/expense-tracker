<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Support\TableExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::user()->expenses()->latest('expense_date')->latest('id');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('item', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
            });
        }
        if ($request->filled('category')) $query->where('category', $request->category);
        if ($request->filled('from')) $query->whereDate('expense_date', '>=', $request->from);
        if ($request->filled('to')) $query->whereDate('expense_date', '<=', $request->to);

        if ($request->filled('export')) {
            return TableExport::download($request->query('export'), 'expenses',
                ['Date', 'Item', 'Category', 'Payment', 'Amount', 'Notes'],
                $query->cursor()->map(fn ($row) => [
                    $row->expense_date->toDateString(), $row->item, $row->category,
                    $row->payment_method ? __(ucwords(str_replace('_', ' ', $row->payment_method))) : '',
                    (float) $row->price, $row->notes,
                ])
            );
        }

        $filteredTotal = (clone $query)->sum('price');
        $expenses = $query->paginate(10)->withQueryString();
        $categories = Auth::user()->expenses()->whereNotNull('category')->where('category', '<>', '')->distinct()->orderBy('category')->pluck('category');

        return view('expenses.index', compact('expenses', 'categories', 'filteredTotal'));
    }

    public function create() { return view('expenses.create'); }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = Auth::id();
        Expense::create($data);
        return redirect()->route('expenses.index')->with('success', __('Expense added successfully.'));
    }

    public function edit(Expense $expense)
    {
        $this->authorizeExpense($expense);
        return view('expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense)
    {
        $this->authorizeExpense($expense);
        $expense->update($this->validated($request));
        return redirect()->route('expenses.index')->with('success', __('Expense updated successfully.'));
    }

    public function destroy(Expense $expense)
    {
        $this->authorizeExpense($expense);
        $expense->delete();
        return redirect()->route('expenses.index')->with('success', __('Expense deleted.'));
    }

    private function validated(Request $request): array
    {
        if (is_string($request->price)) {
            $request->merge(['price' => strtr($request->price, array_combine(
                mb_str_split('०१२३४५६७८९'), str_split('0123456789')
            ))]);
        }

        return $request->validate([
            'expense_date' => ['required', 'date'],
            'item' => ['required', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:80'],
            'price' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:9999999999.99'],
            'payment_method' => ['nullable', 'in:cash,upi,card,debit_card,credit_card,bank_transfer,other'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    private function authorizeExpense(Expense $expense): void
    {
        abort_unless($expense->user_id === Auth::id(), 403);
    }
}
