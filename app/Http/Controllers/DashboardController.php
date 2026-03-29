<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\ExpenseCategory;
use App\Models\MainCategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = Auth::user();

        $today = Carbon::today();
        [$cycleStart, $cycleEnd] = $this->resolveCycle($user, $today);

        $categories = ExpenseCategory::where('user_id', $user->id)
            ->orderBy('name')
            ->get();

        $mainCategories = MainCategory::where('user_id', $user->id)
            ->orderBy('name')
            ->get();

        $transactionsQuery = Transaction::where('user_id', $user->id)
            ->whereBetween('transaction_date', [$cycleStart, $cycleEnd])
            ->orderBy('transaction_date');

        $transactions = $transactionsQuery->get();

        $totalIncome = Transaction::where('user_id', $user->id)
            ->where('type', 'income')
            ->whereDate('transaction_date', '>=', $cycleStart->toDateString())
            ->whereDate('transaction_date', '<=', $cycleEnd->toDateString())
            ->sum('amount');

        $totalExpense = Transaction::where('user_id', $user->id)
            ->where('type', 'expense')
            ->whereDate('transaction_date', '>=', $cycleStart->toDateString())
            ->whereDate('transaction_date', '<=', $cycleEnd->toDateString())
            ->sum('amount');

        $remainingBalance = (float) $user->current_balance;
        $daysLeft = $today->gt($cycleEnd) ? 0 : $today->diffInDays($cycleEnd) + 1;
        $dailyBudget = $daysLeft > 0 ? round($remainingBalance / $daysLeft, 2) : 0;

        $dailyExpenses = $transactions
            ->where('type', 'expense')
            ->groupBy(fn ($t) => $t->transaction_date->format('Y-m-d'))
            ->map(fn ($group) => $group->sum('amount'))
            ->sortKeys();

        $daysExceededDailyBudget = $dailyExpenses
            ->filter(fn ($amount) => $amount > $dailyBudget)
            ->sortKeysDesc()
            ->map(fn ($amount, $date) => [
                'date' => $date,
                'amount' => $amount,
            ])
            ->values();

        $dailyIncomes = $transactions
            ->where('type', 'income')
            ->groupBy(fn ($t) => $t->transaction_date->format('Y-m-d'))
            ->map(fn ($group) => $group->sum('amount'))
            ->sortKeys();

        $currentMonthStart = $today->copy()->startOfMonth();
        $currentMonthEnd = $today->copy()->endOfMonth();
        $currentYearStart = $today->copy()->startOfYear();
        $currentYearEnd = $today->copy()->endOfYear();

        $monthlyIncome = Transaction::where('user_id', $user->id)
            ->where('type', 'income')
            ->whereBetween('transaction_date', [$currentMonthStart, $currentMonthEnd])
            ->sum('amount');

        $monthlyExpense = Transaction::where('user_id', $user->id)
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$currentMonthStart, $currentMonthEnd])
            ->sum('amount');

        $yearlyExpense = Transaction::where('user_id', $user->id)
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$currentYearStart, $currentYearEnd])
            ->sum('amount');

        // Filtered expense data for charts
        $filterStartInput = $request->query('start_date');
        $filterEndInput = $request->query('end_date');
        $filterMainCategoryId = $request->query('main_category_id');
        $filterCategoryId = $request->query('category_id');

        $filterStartDate = $this->parseDateOrDefault($filterStartInput, $currentMonthStart);
        $filterEndDate = $this->parseDateOrDefault($filterEndInput, $currentMonthEnd);

        if ($filterEndDate->lt($filterStartDate)) {
            [$filterStartDate, $filterEndDate] = [$filterEndDate, $filterStartDate];
        }

        $filteredExpensesQuery = Transaction::where('user_id', $user->id)
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$filterStartDate, $filterEndDate]);

        $validMainCategoryId = null;
        if ($filterMainCategoryId && $mainCategories->contains('id', (int) $filterMainCategoryId)) {
            $validMainCategoryId = (int) $filterMainCategoryId;
            $filteredExpensesQuery->whereHas('category', function ($q) use ($validMainCategoryId) {
                $q->where('main_category_id', $validMainCategoryId);
            });
        }

        $validCategoryId = null;
        if ($filterCategoryId && $categories->contains('id', (int) $filterCategoryId)) {
            $validCategoryId = (int) $filterCategoryId;
            $filteredExpensesQuery->where('expense_category_id', $validCategoryId);
        }

        $filteredExpenses = $filteredExpensesQuery->get();

        $expenseByCategory = $filteredExpenses
            ->groupBy('expense_category_id')
            ->mapWithKeys(function ($group, $categoryId) use ($categories) {
                $name = optional($categories->firstWhere('id', $categoryId))->name ?? 'Uncategorized';
                return [$name => $group->sum('amount')];
            })
            ->sortKeys();

        $expenseByCategoryLabels = $expenseByCategory->keys()->values();
        $expenseByCategoryValues = $expenseByCategory->values()->values();

        $filteredExpenseTotal = $filteredExpenses->sum('amount');

        // Income by month (same date range as expense analysis filter)
        $incomeByMonth = Transaction::where('user_id', $user->id)
            ->where('type', 'income')
            ->whereBetween('transaction_date', [$filterStartDate, $filterEndDate])
            ->get()
            ->groupBy(fn ($t) => $t->transaction_date->format('Y-m'))
            ->map(fn ($group) => $group->sum('amount'))
            ->sortKeys();

        $incomeByMonthLabels = $incomeByMonth->keys()->map(function ($key) {
            return \Carbon\Carbon::createFromFormat('Y-m', $key)->format('M Y');
        })->values();

        $incomeByMonthValues = $incomeByMonth->values()->values();

        // Remaining balance by month (simple income - expense per month)
        $balanceMonthInput = $request->query('balance_month');
        if ($balanceMonthInput) {
            try {
                $balanceMonth = Carbon::createFromFormat('Y-m', $balanceMonthInput)->startOfMonth();
            } catch (\Throwable $e) {
                $balanceMonth = $currentMonthStart->copy();
            }
        } else {
            $balanceMonth = $currentMonthStart->copy();
        }

        $balanceMonthStart = $balanceMonth->copy()->startOfMonth();
        $balanceMonthEnd = $balanceMonth->copy()->endOfMonth();

        $balanceMonthIncome = Transaction::where('user_id', $user->id)
            ->where('type', 'income')
            ->whereBetween('transaction_date', [$balanceMonthStart, $balanceMonthEnd])
            ->sum('amount');

        $balanceMonthExpense = Transaction::where('user_id', $user->id)
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$balanceMonthStart, $balanceMonthEnd])
            ->sum('amount');

        $remainingBalanceByMonth = $balanceMonthIncome - $balanceMonthExpense;

        // Remaining balance by day within selected month
        $monthlyExpensesByDay = Transaction::where('user_id', $user->id)
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$balanceMonthStart, $balanceMonthEnd])
            ->orderBy('transaction_date')
            ->get()
            ->groupBy(fn ($t) => $t->transaction_date->format('Y-m-d'))
            ->map(fn ($group) => $group->sum('amount'))
            ->sortKeys();

        $runningExpense = 0;
        $dailyRemainingByMonth = $monthlyExpensesByDay->map(function ($expense, $date) use ($balanceMonthIncome, &$runningExpense) {
            $runningExpense += $expense;

            return [
                'date' => $date,
                'expense' => $expense,
                'remaining' => $balanceMonthIncome - $runningExpense,
            ];
        })->sortByDesc('date')->values();

        return view('dashboard', [
            'user' => $user,
            'cycleStart' => $cycleStart,
            'cycleEnd' => $cycleEnd,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'remainingBalance' => $remainingBalance,
            'daysLeft' => $daysLeft,
            'dailyBudget' => $dailyBudget,
            'dailyExpenses' => $dailyExpenses,
            'dailyIncomes' => $dailyIncomes,
            'daysExceededDailyBudget' => $daysExceededDailyBudget,
            'monthlyIncome' => $monthlyIncome,
            'monthlyExpense' => $monthlyExpense,
            'yearlyExpense' => $yearlyExpense,
            'categories' => $categories,
            'mainCategories' => $mainCategories,
            'filterStartDate' => $filterStartDate->toDateString(),
            'filterEndDate' => $filterEndDate->toDateString(),
            'filterMainCategoryId' => $validMainCategoryId,
            'filterCategoryId' => $validCategoryId,
            'expenseByCategoryLabels' => $expenseByCategoryLabels,
            'expenseByCategoryValues' => $expenseByCategoryValues,
            'filteredExpenseTotal' => $filteredExpenseTotal,
            'incomeByMonthLabels' => $incomeByMonthLabels,
            'incomeByMonthValues' => $incomeByMonthValues,
            'balanceMonth' => $balanceMonth,
            'remainingBalanceByMonth' => $remainingBalanceByMonth,
            'dailyRemainingByMonth' => $dailyRemainingByMonth,
        ]);
    }

    private function resolveCycle($user, Carbon $today): array
    {
        $payday = $user->payday_day_of_month !== null ? (int) $user->payday_day_of_month : null;

        if (! $payday || $payday < 1 || $payday > 31) {
            return [$today->copy()->startOfDay()->startOfMonth(), $today->copy()->startOfDay()->endOfMonth()];
        }

        $daysInMonth = $today->daysInMonth;
        $effectiveDay = min($payday, $daysInMonth);

        $thisMonthPayday = $today->copy()->startOfDay()->startOfMonth()->addDays($effectiveDay - 1);

        if ($today->gte($thisMonthPayday)) {
            $cycleStart = $thisMonthPayday->copy();
            $cycleEnd = $thisMonthPayday->copy()->addMonthNoOverflow()->subDay();
        } else {
            $cycleEnd = $thisMonthPayday->copy()->subDay();
            $cycleStart = $thisMonthPayday->copy()->subMonthNoOverflow();
        }

        return [$cycleStart, $cycleEnd];
    }

    private function parseDateOrDefault(?string $value, Carbon $default): Carbon
    {
        if (! $value) {
            return $default->copy();
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable $e) {
            return $default->copy();
        }
    }
}

