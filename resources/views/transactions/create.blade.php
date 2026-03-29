<x-layouts.app>
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h1 class="h5 fw-semibold mb-3">New transaction</h1>

                    <form method="POST" action="{{ route('transactions.store') }}" class="vstack gap-3">
            @csrf

            <div>
                <label class="form-label small mb-1">Type</label>
                @php
                    $type = old('type', request('type', 'expense'));
                @endphp
                <div class="d-flex gap-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="type" id="type_income" value="income" {{ $type === 'income' ? 'checked' : '' }}>
                        <label class="form-check-label" for="type_income">Income</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="type" id="type_expense" value="expense" {{ $type === 'expense' ? 'checked' : '' }}>
                        <label class="form-check-label" for="type_expense">Expense</label>
                    </div>
                </div>
            </div>

            <div>
                <label for="amount" class="form-label small mb-1">Amount</label>
                <input
                    id="amount"
                    name="amount"
                    type="number"
                    step="0.01"
                    min="0"
                    value="{{ old('amount') }}"
                    required
                    class="form-control"
                >
            </div>

            <div>
                <label for="transaction_date" class="form-label small mb-1">Date</label>
                <div class="input-group">
                    <input
                        id="transaction_date"
                        name="transaction_date"
                        type="text"
                        value="{{ old('transaction_date', now()->toDateString()) }}"
                        required
                        autocomplete="off"
                        class="form-control"
                    >
                    <span class="input-group-text">📅</span>
                </div>
            </div>

            <div>
                <label for="expense_category_id" class="form-label small mb-1">Category (for expenses)</label>
                <select
                    id="expense_category_id"
                    name="expense_category_id"
                    class="form-select"
                >
                    <option value="">Select category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('expense_category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="description" class="form-label small mb-1">Description (optional)</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    class="form-control"
                >{{ old('description') }}</textarea>
            </div>

            <div class="d-flex justify-content-between align-items-center pt-2">
                <a href="{{ route('transactions.index') }}" class="btn btn-link px-0">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    Save transaction
                </button>
            </div>
        </form>
                </div>
            </div>
        </div>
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

