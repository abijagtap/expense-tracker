<?php

namespace App\Http\Controllers;

use App\Support\TableExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BalanceController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', ...($request->filled('from') ? ['after_or_equal:from'] : [])],
        ]);

        $user = $request->user();
        $income = $user->incomes()->selectRaw(
            'id, created_at, income_date as posted, source as description, ROUND(amount * 100) as paise, 1 as credit'
        );
        $expenses = $user->expenses()->selectRaw(
            'id, created_at, expense_date as posted, item as description, -ROUND(price * 100) as paise, 0 as credit'
        );
        $ledger = DB::query()->fromSub($income->unionAll($expenses), 'entries');
        if ($request->filled('to')) {
            $ledger->whereDate('posted', '<=', $request->to);
        }

        // Compute running totals before filtering the start date or paginating.
        $running = (clone $ledger)->selectRaw(
            'entries.*, SUM(paise) OVER (ORDER BY posted, created_at, credit DESC, id ROWS UNBOUNDED PRECEDING) as running'
        );
        $history = DB::query()->fromSub($running, 'history');
        $opening = 0;
        if ($request->filled('from')) {
            $opening = (clone $ledger)->where('posted', '<', $request->from)->sum('paise');
            $ledger->where('posted', '>=', $request->from);
            $history->where('posted', '>=', $request->from);
        }

        $history->orderByDesc('posted')->orderByDesc('created_at')->orderBy('credit')->orderByDesc('id');
        if ($request->filled('export')) {
            return TableExport::download($request->query('export'), 'balance',
                ['Date', 'Description', 'Amount', 'Running balance'],
                $history->cursor()->map(fn ($row) => [
                    $row->posted, $row->description, $row->paise / 100, $row->running / 100,
                ])
            );
        }

        $received = (clone $ledger)->where('credit', 1)->sum('paise');
        $spent = -$ledger->where('credit', 0)->sum('paise');
        $closing = $opening + $received - $spent;
        $rows = $history->paginate(20)->withQueryString();

        return view('balance', compact('opening', 'received', 'spent', 'closing', 'rows'));
    }
}
