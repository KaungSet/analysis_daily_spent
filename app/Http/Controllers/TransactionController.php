<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = Transaction::with('category')
            ->where('user_id', $user->id)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');

        if ($startDate) {
            $query->whereDate('transaction_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('transaction_date', '<=', $endDate);
        }

        $transactions = $query->paginate(15)->withQueryString();

        return view('transactions.index', [
            'transactions' => $transactions,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }

    public function byDate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
        ]);

        $transactions = Transaction::with('category')
            ->where('user_id', Auth::id())
            ->whereDate('transaction_date', $validated['date'])
            ->orderBy('id')
            ->get();

        return response()->json([
            'transactions' => $transactions->map(function (Transaction $t) {
                return [
                    'id' => $t->id,
                    'type' => $t->type,
                    'formatted_amount' => number_format($t->amount, 2),
                    'description' => $t->description,
                    'category_name' => $t->category?->name,
                    'show_url' => route('transactions.show', $t),
                ];
            }),
        ]);
    }

    public function show(Transaction $transaction): View
    {
        $this->authorizeTransaction($transaction);

        $transaction->load('category');

        return view('transactions.show', [
            'transaction' => $transaction,
        ]);
    }

    public function create(): View
    {
        $categories = ExpenseCategory::where('user_id', Auth::id())
            ->orderBy('name')
            ->get();

        return view('transactions.create', [
            'categories' => $categories,
        ]);
    }

    public function edit(Transaction $transaction): View
    {
        $this->authorizeTransaction($transaction);

        $categories = ExpenseCategory::where('user_id', Auth::id())
            ->orderBy('name')
            ->get();

        return view('transactions.edit', [
            'transaction' => $transaction,
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:income,expense'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'transaction_date' => ['required', 'date'],
            'expense_category_id' => ['nullable', 'exists:expense_categories,id'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validated['type'] === 'expense' && empty($validated['expense_category_id'])) {
            return back()
                ->withErrors(['expense_category_id' => 'Category is required for expenses.'])
                ->withInput();
        }

        Transaction::create([
            'user_id' => Auth::id(),
            'expense_category_id' => $validated['expense_category_id'] ?? null,
            'type' => $validated['type'],
            'amount' => $validated['amount'],
            'transaction_date' => Carbon::parse($validated['transaction_date']),
            'description' => $validated['description'] ?? null,
        ]);

        $user = Auth::user();
        $amount = (float) $validated['amount'];
        if ($validated['type'] === 'income') {
            $user->increment('current_balance', $amount);
        } else {
            $user->decrement('current_balance', $amount);
        }

        return redirect()
            ->route('transactions.index')
            ->with('status', 'Transaction recorded successfully.');
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorizeTransaction($transaction);

        $validated = $request->validate([
            'type' => ['required', 'in:income,expense'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'transaction_date' => ['required', 'date'],
            'expense_category_id' => ['nullable', 'exists:expense_categories,id'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validated['type'] === 'expense' && empty($validated['expense_category_id'])) {
            return back()
                ->withErrors(['expense_category_id' => 'Category is required for expenses.'])
                ->withInput();
        }

        $user = Auth::user();
        $oldType = $transaction->type;
        $oldAmount = (float) $transaction->amount;
        $newType = $validated['type'];
        $newAmount = (float) $validated['amount'];

        $transaction->update([
            'type' => $newType,
            'amount' => $newAmount,
            'transaction_date' => Carbon::parse($validated['transaction_date']),
            'expense_category_id' => $validated['expense_category_id'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        // Reverse old transaction effect on balance, then apply new
        if ($oldType === 'income') {
            $user->decrement('current_balance', $oldAmount);
        } else {
            $user->increment('current_balance', $oldAmount);
        }
        if ($newType === 'income') {
            $user->increment('current_balance', $newAmount);
        } else {
            $user->decrement('current_balance', $newAmount);
        }

        return redirect()
            ->route('transactions.show', $transaction)
            ->with('status', 'Transaction updated successfully.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $this->authorizeTransaction($transaction);

        $user = Auth::user();
        if ($transaction->type === 'income') {
            $user->decrement('current_balance', (float) $transaction->amount);
        } else {
            $user->increment('current_balance', (float) $transaction->amount);
        }

        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('status', 'Transaction deleted.');
    }

    protected function authorizeTransaction(Transaction $transaction): void
    {
        abort_unless($transaction->user_id === Auth::id(), 403);
    }
}

