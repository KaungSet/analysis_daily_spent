<x-layouts.app>
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Transactions</h1>
        <a href="{{ route('transactions.create') }}" class="px-3 py-1.5 rounded-sm border border-[#19140035] dark:border-[#3E3E3A] text-sm hover:border-black dark:hover:border-white">
            + Add transaction
        </a>
    </div>

    <form method="GET" class="mb-4 grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
        <div>
            <label class="block mb-1">From</label>
            <input
                type="date"
                name="start_date"
                value="{{ $startDate }}"
                class="w-full rounded-sm border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] px-3 py-1.5 text-sm"
            >
        </div>
        <div>
            <label class="block mb-1">To</label>
            <input
                type="date"
                name="end_date"
                value="{{ $endDate }}"
                class="w-full rounded-sm border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] px-3 py-1.5 text-sm"
            >
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="px-4 py-1.5 rounded-sm bg-[#1b1b18] text-white border border-black text-sm hover:bg-black">
                Filter
            </button>
            <a href="{{ route('transactions.index') }}" class="px-3 py-1.5 rounded-sm border border-[#19140035] dark:border-[#3E3E3A] text-sm">
                Clear
            </a>
        </div>
    </form>

    @if ($transactions->isEmpty())
        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
            No transactions found for this period.
        </p>
    @else
        <div class="overflow-hidden rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615]">
            <table class="min-w-full text-sm">
                <thead class="bg-[#FDFDFC] dark:bg-[#0a0a0a] border-b border-[#e3e3e0] dark:border-[#3E3E3A]">
                    <tr>
                        <th class="px-4 py-2 text-left font-medium">Date</th>
                        <th class="px-4 py-2 text-left font-medium">Type</th>
                        <th class="px-4 py-2 text-left font-medium">Category</th>
                        <th class="px-4 py-2 text-left font-medium">Description</th>
                        <th class="px-4 py-2 text-right font-medium">Amount</th>
                        <th class="px-4 py-2 text-right font-medium w-32">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions as $transaction)
                        <tr class="border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                            <td class="px-4 py-2 align-top">
                                {{ $transaction->transaction_date->format('M d, Y') }}
                            </td>
                            <td class="px-4 py-2 align-top">
                                @if ($transaction->type === 'income')
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700">Income</span>
                                @else
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-rose-100 text-rose-700">Expense</span>
                                @endif
                            </td>
                            <td class="px-4 py-2 align-top">
                                {{ $transaction->category?->name ?? '—' }}
                            </td>
                            <td class="px-4 py-2 align-top text-[#706f6c] dark:text-[#A1A09A]">
                                {{ $transaction->description }}
                            </td>
                            <td class="px-4 py-2 align-top text-right font-medium">
                                @if ($transaction->type === 'income') + @else − @endif
                                {{ number_format($transaction->amount, 2) }}
                            </td>
                            <td class="px-4 py-2 align-top text-right space-x-2">
                                <a href="{{ route('transactions.show', $transaction) }}" class="text-xs underline underline-offset-2">
                                    View
                                </a>
                                <a href="{{ route('transactions.edit', $transaction) }}" class="text-xs underline underline-offset-2">
                                    Edit
                                </a>
                                <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-[#f53003] dark:text-[#FF4433] underline underline-offset-2" onclick="return confirm('Delete this transaction?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $transactions->links() }}
        </div>
    @endif
</x-layouts.app>

