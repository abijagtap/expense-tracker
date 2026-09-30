<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        $monthTotal = $user->expenses()->whereBetween('expense_date', [$monthStart, $monthEnd])->sum('price');
        $allTotal = $user->expenses()->sum('price');
        $monthCount = $user->expenses()->whereBetween('expense_date', [$monthStart, $monthEnd])->count();
        $recentExpenses = $user->expenses()->latest('expense_date')->latest('id')->limit(6)->get();

        return view('dashboard', compact('monthTotal', 'allTotal', 'monthCount', 'recentExpenses'));
    }
}
