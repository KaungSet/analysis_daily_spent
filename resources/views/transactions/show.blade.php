<x-layouts.app>
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
        <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap mb-3">
            <div>
                <h1 class="h4 fw-semibold mb-1">Transaction details</h1>
                <p class="text-body-secondary mb-0">
                    {{ $transaction->transaction_date->format('M d, Y') }}
                    ·
                    @if ($transaction->type === 'income')
                        Income
                    @else
                        Expense
                    @endif
                </p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-outline-secondary btn-sm">
                    Edit
                </a>
                <form method="POST" action="{{ route('transactions.destroy', $transaction) }}">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="btn btn-outline-danger btn-sm"
                        onclick="return confirm('Delete this transaction?')"
                    >
                        Delete
                    </button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5 col-sm-4 text-body-secondary">Amount</dt>
                    <dd class="col-7 col-sm-8 text-end fw-semibold">
                    @if ($transaction->type === 'income') + @else − @endif
                    {{ number_format($transaction->amount, 2) }}
                    </dd>

                    <dt class="col-5 col-sm-4 text-body-secondary">Category</dt>
                    <dd class="col-7 col-sm-8 text-end">{{ $transaction->category?->name ?? '—' }}</dd>

                    <dt class="col-5 col-sm-4 text-body-secondary">Date</dt>
                    <dd class="col-7 col-sm-8 text-end">{{ $transaction->transaction_date->format('M d, Y') }}</dd>

                    <dt class="col-5 col-sm-4 text-body-secondary">Created at</dt>
                    <dd class="col-7 col-sm-8 text-end">{{ $transaction->created_at->format('M d, Y H:i') }}</dd>

                    <dt class="col-5 col-sm-4 text-body-secondary">Last updated</dt>
                    <dd class="col-7 col-sm-8 text-end">{{ $transaction->updated_at->format('M d, Y H:i') }}</dd>

                    <dt class="col-5 col-sm-4 text-body-secondary">Description</dt>
                    <dd class="col-7 col-sm-8 text-end">
                        <span class="d-inline-block text-break">{{ $transaction->description ?: '—' }}</span>
                    </dd>
                </dl>
            </div>
        </div>

        <div class="mt-3">
            <a href="{{ route('transactions.index') }}" class="btn btn-link px-0">
                ← Back to transactions
            </a>
        </div>
        </div>
    </div>
</x-layouts.app>

