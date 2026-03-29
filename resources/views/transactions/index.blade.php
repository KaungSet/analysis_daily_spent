<x-layouts.app>
    <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-3">
        <h1 class="h4 fw-semibold mb-0">Transactions</h1>
        <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm">
            + Add transaction
        </a>
    </div>

    <form method="GET" class="card mb-3">
        <div class="card-body">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-sm-4">
                    <label class="form-label small mb-1">From</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
                </div>
                <div class="col-12 col-sm-4">
                    <label class="form-label small mb-1">To</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
                </div>
                <div class="col-12 col-sm-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        Filter
                    </button>
                    <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary btn-sm">
                        Clear
                    </a>
                </div>
            </div>
        </div>
    </form>

    @if ($transactions->isEmpty())
        <p class="text-body-secondary">
            No transactions found for this period.
        </p>
    @else
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                    <tr>
                        <th scope="col">Date</th>
                        <th scope="col">Type</th>
                        <th scope="col">Category</th>
                        <th scope="col">Description</th>
                        <th scope="col" class="text-end">Amount</th>
                        <th scope="col" class="text-end" style="width: 160px;">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($transactions as $transaction)
                        <tr>
                            <td>
                                {{ $transaction->transaction_date->format('M d, Y') }}
                            </td>
                            <td>
                                @if ($transaction->type === 'income')
                                    <span class="badge text-bg-success">Income</span>
                                @else
                                    <span class="badge text-bg-danger">Expense</span>
                                @endif
                            </td>
                            <td>
                                {{ $transaction->category?->name ?? '—' }}
                            </td>
                            <td class="text-body-secondary">
                                {{ $transaction->description }}
                            </td>
                            <td class="text-end fw-semibold">
                                @if ($transaction->type === 'income') + @else − @endif
                                {{ number_format($transaction->amount, 2) }}
                            </td>
                            <td class="text-end">
                                <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-outline-secondary btn-sm">
                                    View
                                </a>
                                <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-outline-secondary btn-sm">
                                    Edit
                                </a>
                                <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this transaction?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $transactions->links() }}
        </div>
    @endif
</x-layouts.app>

