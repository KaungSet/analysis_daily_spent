<x-layouts.app>
    <div class="max-w-2xl">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h1 class="text-xl font-semibold mb-1">Transaction details</h1>
                <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    {{ $transaction->transaction_date->format('M d, Y') }}
                    ·
                    @if ($transaction->type === 'income')
                        Income
                    @else
                        Expense
                    @endif
                </p>
            </div>
            <div class="flex items-center gap-2 text-sm">
                <a href="{{ route('transactions.edit', $transaction) }}" class="px-3 py-1.5 rounded-sm border border-[#19140035] dark:border-[#3E3E3A] hover:border-black dark:hover:border-white">
                    Edit
                </a>
                <form method="POST" action="{{ route('transactions.destroy', $transaction) }}">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="px-3 py-1.5 rounded-sm border border-[#f53003] text-[#f53003] dark:border-[#FF4433] dark:text-[#FF4433] text-xs"
                        onclick="return confirm('Delete this transaction?')"
                    >
                        Delete
                    </button>
                </form>
            </div>
        </div>

        <div class="rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] p-4 text-sm space-y-3">
            <div class="flex justify-between">
                <span class="text-[#706f6c] dark:text-[#A1A09A]">Amount</span>
                <span class="font-semibold">
                    @if ($transaction->type === 'income') + @else − @endif
                    {{ number_format($transaction->amount, 2) }}
                </span>
            </div>

            <div class="flex justify-between">
                <span class="text-[#706f6c] dark:text-[#A1A09A]">Category</span>
                <span>{{ $transaction->category?->name ?? '—' }}</span>
            </div>

            <div class="flex justify-between">
                <span class="text-[#706f6c] dark:text-[#A1A09A]">Date</span>
                <span>{{ $transaction->transaction_date->format('M d, Y') }}</span>
            </div>

            <div class="flex justify-between">
                <span class="text-[#706f6c] dark:text-[#A1A09A]">Created at</span>
                <span>{{ $transaction->created_at->format('M d, Y H:i') }}</span>
            </div>

            <div class="flex justify-between">
                <span class="text-[#706f6c] dark:text-[#A1A09A]">Last updated</span>
                <span>{{ $transaction->updated_at->format('M d, Y H:i') }}</span>
            </div>

            <div>
                <span class="block text-[#706f6c] dark:text-[#A1A09A] mb-1">Description</span>
                <p class="whitespace-pre-wrap">
                    {{ $transaction->description ?: '—' }}
                </p>
            </div>
        </div>

        <div class="mt-4 text-sm">
            <a href="{{ route('transactions.index') }}" class="underline underline-offset-2">
                ← Back to transactions
            </a>
        </div>
    </div>
</x-layouts.app>

