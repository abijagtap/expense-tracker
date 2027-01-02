<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $received = round($user->incomes()->sum('amount') * 100);
        $spent = round($user->expenses()->sum('price') * 100);
        $closing = $received - $spent;
        $period = [
            'from' => today()->startOfMonth()->toDateString(),
            'to' => today()->endOfMonth()->toDateString(),
        ];
        $monthIncome = $user->incomes()->whereBetween('income_date', array_values($period))
            ->selectRaw('COUNT(*) as entries, SUM(amount) as total')->first();
        $monthExpenses = $user->expenses()->whereBetween('expense_date', array_values($period))
            ->selectRaw('COUNT(*) as entries, SUM(price) as total')->first();

        $recentExpenses = $user->expenses()->latest('expense_date')->latest('id')->limit(6)->get();

        return view('dashboard', compact('period', 'monthIncome', 'monthExpenses', 'received', 'spent', 'closing', 'recentExpenses'));
    }
}
