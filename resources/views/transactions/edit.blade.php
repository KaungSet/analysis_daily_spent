<x-layouts.app>
    <div class="max-w-md">
        <h1 class="text-xl font-semibold mb-4">Edit transaction</h1>

        <form method="POST" action="{{ route('transactions.update', $transaction) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm mb-1">Type</label>
                @php
                    $type = old('type', $transaction->type);
                @endphp
                <div class="flex items-center gap-4 text-sm">
                    <label class="inline-flex items-center gap-2">
                        <input type="radio" name="type" value="income" {{ $type === 'income' ? 'checked' : '' }}>
                        <span>Income</span>
                    </label>
                    <label class="inline-flex items-center gap-2">
                        <input type="radio" name="type" value="expense" {{ $type === 'expense' ? 'checked' : '' }}>
                        <span>Expense</span>
                    </label>
                </div>
            </div>

            <div>
                <label for="amount" class="block text-sm mb-1">Amount</label>
                <input
                    id="amount"
                    name="amount"
                    type="number"
                    step="0.01"
                    min="0"
                    value="{{ old('amount', $transaction->amount) }}"
                    required
                    class="w-full rounded-sm border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] px-3 py-2 text-sm"
                >
            </div>

            <div>
                <label for="transaction_date" class="block text-sm mb-1">Date</label>
                <div class="relative">
                    <input
                        id="transaction_date"
                        name="transaction_date"
                        type="text"
                        value="{{ old('transaction_date', $transaction->transaction_date->toDateString()) }}"
                        required
                        autocomplete="off"
                        class="w-full rounded-sm border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] px-3 py-2 text-sm pr-9"
                    >
                    <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-[#706f6c] dark:text-[#A1A09A]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v9a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3A1 1 0 006 2zm0 6a1 1 0 011-1h1v1a1 1 0 102 0V7h1a1 1 0 011 1v1h-1a1 1 0 100 2h1v1a1 1 0 01-1 1h-1v-1a1 1 0 10-2 0v1H9a1 1 0 01-1-1v-1h1a1 1 0 100-2H8V8z" />
                        </svg>
                    </span>
                </div>
            </div>

            <div>
                <label for="expense_category_id" class="block text-sm mb-1">Category (for expenses)</label>
                <select
                    id="expense_category_id"
                    name="expense_category_id"
                    class="w-full rounded-sm border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] px-3 py-2 text-sm"
                >
                    <option value="">Select category</option>
                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected(old('expense_category_id', $transaction->expense_category_id) == $category->id)
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="description" class="block text-sm mb-1">Description (optional)</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    class="w-full rounded-sm border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] px-3 py-2 text-sm"
                >{{ old('description', $transaction->description) }}</textarea>
            </div>

            <div class="flex items-center justify-between">
                <a href="{{ route('transactions.show', $transaction) }}" class="text-sm underline underline-offset-2">
                    Cancel
                </a>
                <button
                    type="submit"
                    class="px-4 py-2 rounded-sm bg-[#1b1b18] text-white text-sm border border-black hover:bg-black"
                >
                    Update transaction
                </button>
            </div>
        </form>
    </div>

    {{-- Flatpickr calendar for transaction date --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.flatpickr) {
                window.flatpickr('#transaction_date', {
                    dateFormat: 'Y-m-d',
                    allowInput: true,
                });
            }
        });
    </script>
</x-layouts.app>

