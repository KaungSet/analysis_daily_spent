<x-layouts.app>
    <div class="vstack gap-4">
        <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
            <div>
                <h1 class="h4 fw-semibold mb-1">Hi {{ $user->name }},</h1>
                <p class="text-body-secondary mb-0">
                    Here’s an overview of your current cycle
                    ({{ $cycleStart->format('M d, Y') }} – {{ $cycleEnd->format('M d, Y') }}).
                </p>
            </div>
            <div class="text-end text-body-secondary small">
                <p class="mb-0">Today: {{ now()->format('M d, Y') }}</p>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-body-secondary small mb-1">Remaining balance</div>
                        <div class="fs-3 fw-semibold">
                    {{ number_format($remainingBalance, 2) }}
                        </div>
                        <div class="mt-3 pt-3 border-top small">
                            <div class="d-flex justify-content-between align-items-baseline gap-2 mb-2">
                                <span class="text-body-secondary">This month total income</span>
                                <span class="fw-semibold text-nowrap">{{ number_format($monthlyIncome, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-baseline gap-2 mb-0">
                                <span class="text-body-secondary">This month total expense</span>
                                <span class="fw-semibold text-nowrap">{{ number_format($monthlyExpense, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-body-secondary small mb-1">Days left in cycle</div>
                        <div class="fs-3 fw-semibold">
                    {{ $daysLeft }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-body-secondary small mb-1">Daily budget allowance</div>
                        <div class="fs-3 fw-semibold">
                    {{ number_format($dailyBudget, 2) }}
                        </div>
                        @if ($daysExceededDailyBudget->isNotEmpty())

                            <div class="mt-3">
                                <div class="small fw-semibold mb-2">Days over budget</div>
                                <div class="overflow-y-auto small" style="max-height: 180px;">
                                    <div class="list-group list-group-flush">
                                        @foreach ($daysExceededDailyBudget as $day)
                                            @php $dayLabel = \Carbon\Carbon::parse($day['date'])->format('M d, Y'); @endphp
                                            <button
                                                type="button"
                                                class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 js-day-budget-transactions"
                                                data-date="{{ $day['date'] }}"
                                                data-date-label="{{ $dayLabel }}"
                                            >
                                                <span>{{ $dayLabel }}</span>
                                                <span class="fw-semibold">{{ number_format($day['amount'], 2) }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="text-body-secondary small mt-2">
                        No days have exceeded your daily budget in this cycle.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-body-secondary small mb-1">This month / year expenses</div>
                        <div class="small">
                            <span class="fw-semibold">{{ number_format($monthlyExpense, 2) }}</span>
                            <span class="text-body-secondary"> this month</span>
                        </div>
                        <div class="small">
                            <span class="fw-semibold">{{ number_format($yearlyExpense, 2) }}</span>
                            <span class="text-body-secondary"> this year</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                            <div class="text-body-secondary small">Remaining balance by month</div>
                            <form method="GET" action="{{ route('dashboard') }}">
                        <select
                            name="balance_month"
                            onchange="this.form.submit()"
                                    class="form-select form-select-sm"
                        >
                            @php
                                $monthSelectBase = \Carbon\Carbon::now()->copy()->startOfYear();
                            @endphp
                            @for ($i = 0; $i < 12; $i++)
                                @php
                                    $optionMonth = $monthSelectBase->copy()->addMonths($i);
                                    $value = $optionMonth->format('Y-m');
                                @endphp
                                <option value="{{ $value }}" @selected($balanceMonth->format('Y-m') === $value)>
                                    {{ $optionMonth->format('M Y') }}
                                </option>
                            @endfor
                        </select>
                    </form>
                </div>
                        <div class="d-flex justify-content-between align-items-baseline mt-2">
                            <span class="text-body-secondary small">{{ $balanceMonth->format('M Y') }}</span>
                            <span class="fw-semibold">{{ number_format($remainingBalanceByMonth, 2) }}</span>
                        </div>

                        <div class="mt-2 small">
                            @if ($dailyRemainingByMonth->isEmpty())
                                <div class="text-body-secondary">
                                    No expenses recorded for this month yet.
                                </div>
                            @else
                                <div class="table-responsive" style="max-height: 180px;">
                                    <table class="table table-sm mb-0">
                                        <tbody>
                                            @foreach ($dailyRemainingByMonth as $day)
                                                <tr>
                                                    <td class="text-body-secondary">
                                                        {{ \Carbon\Carbon::parse($day['date'])->format('M d') }}
                                                    </td>
                                                    <td class="text-end fw-semibold">
                                                        {{ number_format($day['remaining'], 2) }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-lg-8">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                            <h2 class="h6 mb-0">Cycle income vs expenses</h2>
                            <div class="text-body-secondary small">Daily totals within current cycle</div>
                        </div>
                        <div style="height: 280px;">
                            <canvas id="cycleChart" class="w-100 h-100"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="vstack gap-3">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="h6 mb-3">Quick actions</h2>
                            <div class="list-group">
                                <a href="{{ route('transactions.create') }}?type=income" class="list-group-item list-group-item-action">
                                    + Add income
                                </a>
                                <a href="{{ route('transactions.create') }}?type=expense" class="list-group-item list-group-item-action">
                                    − Add expense
                                </a>
                                <a href="{{ route('categories.index') }}" class="list-group-item list-group-item-action">
                                    Manage categories
                                </a>
                                <a href="{{ route('settings.cycle.edit') }}" class="list-group-item list-group-item-action">
                                    Adjust cycle / payday
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h2 class="h6 mb-3">Cycle details</h2>
                            <dl class="row mb-0 small">
                                <dt class="col-6 text-body-secondary">Total income</dt>
                                <dd class="col-6 text-end fw-semibold">{{ number_format($totalIncome, 2) }}</dd>
                                <dt class="col-6 text-body-secondary">Total expenses</dt>
                                <dd class="col-6 text-end fw-semibold">{{ number_format($totalExpense, 2) }}</dd>
                            </dl>
                            @if ($totalIncome > 0)
                                <div class="text-body-secondary small pt-2 border-top mt-2">
                                    {{ number_format($totalExpense / $totalIncome * 100, 1) }}% of Total Income used
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap mb-3">
                    <div>
                        <h2 class="h6 fw-semibold mb-1">Expense analysis</h2>
                        <div class="text-body-secondary small">
                            Filter by date range, main category, and sub category.
                        </div>
                    </div>
                    <form method="GET" action="{{ route('dashboard') }}" class="row g-2 align-items-end">
                        <div class="col-12 col-sm-6 col-lg">
                            <label class="form-label small mb-1">From</label>
                            <input type="date" name="start_date" value="{{ $filterStartDate }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-12 col-sm-6 col-lg">
                            <label class="form-label small mb-1">To</label>
                            <input type="date" name="end_date" value="{{ $filterEndDate }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-12 col-sm-6 col-lg">
                            <label class="form-label small mb-1">Main category</label>
                            <select id="filter_main_category_id" name="main_category_id" class="form-select form-select-sm">
                                <option value="">All</option>
                                @foreach ($mainCategories as $main)
                                    <option value="{{ $main->id }}" @selected($filterMainCategoryId === $main->id)>{{ $main->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg">
                            <label class="form-label small mb-1">Sub category</label>
                            <select id="filter_category_id" name="category_id" class="form-select form-select-sm">
                                <option value="">All</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" data-main-category-id="{{ $category->main_category_id ?? '' }}" @selected($filterCategoryId === $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-lg-auto d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm">Apply</button>
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                        </div>
                    </form>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-lg-6">
                        <div class="h6 mb-2">Expenses by category</div>
                        <div style="height: 280px;">
                            <canvas id="expenseCategoryPie" class="w-100 h-100"></canvas>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6 d-flex align-items-center">
                        <div>
                            <div class="h6 mb-2">Total expenses (filtered)</div>
                            <div class="display-6 fw-semibold">{{ number_format($filteredExpenseTotal, 2) }}</div>
                            <div class="text-body-secondary small mt-1">
                                For the selected date range and categories
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h2 class="h6 fw-semibold mb-1">Income by month</h2>
                <div class="text-body-secondary small mb-3">
                    Monthly income for the selected date range (use the filters above, then Apply).
                </div>
                <div style="height: 280px;">
                    <canvas id="incomeByMonthBar" class="w-100 h-100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="dayTransactionsModal" tabindex="-1" aria-labelledby="dayTransactionsModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5 mb-0" id="dayTransactionsModalTitle">Transactions</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="dayTransactionsModalLoading" class="text-body-secondary mb-0">Loading…</p>
                    <p id="dayTransactionsModalError" class="text-danger mb-0 d-none"></p>
                    <div id="dayTransactionsModalContent" class="d-none">
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Type</th>
                                        <th scope="col" class="text-end">Amount</th>
                                        <th scope="col">Category</th>
                                        <th scope="col">Description</th>
                                        <th scope="col"></th>
                                    </tr>
                                </thead>
                                <tbody id="dayTransactionsModalTbody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        (function () {
            const modalEl = document.getElementById('dayTransactionsModal');
            const titleEl = document.getElementById('dayTransactionsModalTitle');
            const loadingEl = document.getElementById('dayTransactionsModalLoading');
            const errorEl = document.getElementById('dayTransactionsModalError');
            const contentEl = document.getElementById('dayTransactionsModalContent');
            const tbodyEl = document.getElementById('dayTransactionsModalTbody');
            if (!modalEl || !tbodyEl) return;

            const url = @json(route('transactions.by-date'));

            function esc(s) {
                return String(s ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            document.querySelectorAll('.js-day-budget-transactions').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    const date = btn.getAttribute('data-date');
                    const label = btn.getAttribute('data-date-label') || date;
                    titleEl.textContent = 'Transactions — ' + label;
                    loadingEl.classList.remove('d-none');
                    errorEl.classList.add('d-none');
                    errorEl.textContent = '';
                    contentEl.classList.add('d-none');
                    tbodyEl.replaceChildren();
                    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modal.show();

                    try {
                        const res = await fetch(url + '?date=' + encodeURIComponent(date), {
                            headers: {
                                Accept: 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                        });
                        if (!res.ok) throw new Error('Could not load transactions.');
                        const data = await res.json();
                        const rows = data.transactions || [];
                        loadingEl.classList.add('d-none');
                        if (rows.length === 0) {
                            const tr = document.createElement('tr');
                            const td = document.createElement('td');
                            td.colSpan = 5;
                            td.className = 'text-body-secondary';
                            td.textContent = 'No transactions for this date.';
                            tr.appendChild(td);
                            tbodyEl.appendChild(tr);
                        } else {
                            rows.forEach((t) => {
                                const tr = document.createElement('tr');
                                const typeLabel = t.type === 'income' ? 'Income' : 'Expense';
                                const sign = t.type === 'income' ? '+' : '−';
                                tr.innerHTML =
                                    '<td>' + esc(typeLabel) + '</td>' +
                                    '<td class="text-end text-nowrap fw-semibold">' + esc(sign + t.formatted_amount) + '</td>' +
                                    '<td>' + esc(t.category_name || '—') + '</td>' +
                                    '<td class="small text-break">' + esc(t.description || '—') + '</td>' +
                                    '<td><a href="' + esc(t.show_url) + '" class="btn btn-sm btn-outline-secondary">View</a></td>';
                                tbodyEl.appendChild(tr);
                            });
                        }
                        contentEl.classList.remove('d-none');
                    } catch (e) {
                        loadingEl.classList.add('d-none');
                        errorEl.textContent = e.message || 'Something went wrong.';
                        errorEl.classList.remove('d-none');
                    }
                });
            });
        })();
    </script>
    <script>
        (function () {
            const mainSelect = document.getElementById('filter_main_category_id');
            const subSelect = document.getElementById('filter_category_id');
            if (!mainSelect || !subSelect) return;

            function filterSubCategories() {
                const mainId = mainSelect.value || '';
                const currentSubId = subSelect.value;
                let currentOptionVisible = false;
                for (const opt of subSelect.options) {
                    if (opt.value === '') {
                        opt.hidden = false;
                        continue;
                    }
                    const optMainId = (opt.getAttribute('data-main-category-id') || '').toString();
                    const visible = !mainId || optMainId === mainId;
                    opt.hidden = !visible;
                    if (opt.value === currentSubId) currentOptionVisible = visible;
                }
                if (!currentOptionVisible) subSelect.value = '';
            }

            mainSelect.addEventListener('change', filterSubCategories);
            filterSubCategories();
        })();

        const expenseData = @json($dailyExpenses);
        const incomeData = @json($dailyIncomes);

        const labels = Array.from(new Set([
            ...Object.keys(expenseData),
            ...Object.keys(incomeData),
        ])).sort();

        const expenseValues = labels.map(date => parseFloat(expenseData[date] ?? 0));
        const incomeValues = labels.map(date => parseFloat(incomeData[date] ?? 0));

        const formatAmount = (value) =>
            Number(value || 0).toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });

        const ctx = document.getElementById('cycleChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [
                        {
                            label: 'Expenses',
                            data: expenseValues,
                            borderColor: '#f53003',
                            backgroundColor: 'rgba(245, 48, 3, 0.1)',
                            tension: 0.3,
                        },
                        {
                            label: 'Income',
                            data: incomeValues,
                            borderColor: '#0f766e',
                            backgroundColor: 'rgba(15, 118, 110, 0.1)',
                            tension: 0.3,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                boxWidth: 8,
                            },
                        },
                        tooltip: {
                            callbacks: {
                                label: (context) => {
                                    const label = context.dataset.label || '';
                                    const value = formatAmount(context.parsed.y);
                                    return `${label}: ${value}`;
                                },
                            },
                        },
                    },
                    scales: {
                        x: {
                            ticks: {
                                autoSkip: true,
                                maxTicksLimit: 8,
                            },
                        },
                        y: {
                            beginAtZero: true,
                        },
                    },
                },
            });
        }

        const categoryLabels = @json($expenseByCategoryLabels);
        const categoryValues = @json($expenseByCategoryValues);
        const incomeByMonthLabels = @json($incomeByMonthLabels);
        const incomeByMonthValues = @json($incomeByMonthValues);

        const incomeBarCtx = document.getElementById('incomeByMonthBar');
        if (incomeBarCtx) {
            new Chart(incomeBarCtx, {
                type: 'bar',
                data: {
                    labels: incomeByMonthLabels,
                    datasets: [{
                        label: 'Income',
                        data: incomeByMonthValues,
                        backgroundColor: 'rgba(15, 118, 110, 0.7)',
                        borderColor: '#0f766e',
                        borderWidth: 1,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom',
                            labels: { usePointStyle: true, boxWidth: 8 },
                        },
                        tooltip: {
                            callbacks: {
                                label: (context) => {
                                    const value = formatAmount(context.parsed.y);
                                    return `Income: ${value}`;
                                },
                            },
                        },
                    },
                    scales: {
                        x: {
                            ticks: { autoSkip: true, maxTicksLimit: 12 },
                        },
                        y: {
                            beginAtZero: true,
                        },
                    },
                },
            });
        }

        const pieCtx = document.getElementById('expenseCategoryPie');
        if (pieCtx && categoryLabels.length) {
            new Chart(pieCtx, {
                type: 'pie',
                data: {
                    labels: categoryLabels,
                    datasets: [{
                        data: categoryValues,
                        backgroundColor: [
                            '#f97316',
                            '#22c55e',
                            '#3b82f6',
                            '#a855f7',
                            '#ec4899',
                            '#eab308',
                            '#14b8a6',
                        ],
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                boxWidth: 8,
                            },
                        },
                        tooltip: {
                            callbacks: {
                                label: (context) => {
                                    const label = context.label || '';
                                    const value = context.parsed || 0;
                                    const total = context.chart.data.datasets[0].data
                                        .reduce((sum, v) => sum + (v || 0), 0) || 1;
                                    const percent = ((value / total) * 100).toFixed(1);
                                    return `${label}: ${formatAmount(value)} (${percent}%)`;
                                },
                            },
                        },
                    },
                },
            });
        }

    </script>
</x-layouts.app>

