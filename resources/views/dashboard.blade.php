<x-layouts.app>
    <div class="space-y-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold mb-1">Hi {{ $user->name }},</h1>
                <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    Here’s an overview of your current cycle
                    ({{ $cycleStart->format('M d, Y') }} – {{ $cycleEnd->format('M d, Y') }}).
                </p>
            </div>
            <div class="text-right text-xs text-[#706f6c] dark:text-[#A1A09A]">
                <p>Today: {{ now()->format('M d, Y') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] p-4">
                <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] mb-1">Remaining balance</p>
                <p class="text-2xl font-semibold">
                    {{ number_format($remainingBalance, 2) }}
                </p>
            </div>
            <div class="rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] p-4">
                <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] mb-1">Days left in cycle</p>
                <p class="text-2xl font-semibold">
                    {{ $daysLeft }}
                </p>
            </div>
            <div class="rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] p-4">
                <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] mb-1">Daily budget allowance</p>
                <p class="text-2xl font-semibold">
                    {{ number_format($dailyBudget, 2) }}
                </p>
                @if ($daysExceededDailyBudget->isNotEmpty())

                    <div class="mt-4 rounded-sm border border-dashed border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#f9f9f6] dark:bg-[#1b1b18] px-3 py-2 text-xs">
                        <p class="font-medium mb-1">Recent days over budget</p>
                        <ul class="space-y-0.5">
                            @foreach ($daysExceededDailyBudget->take(100) as $day)
                                <li class="flex justify-between">
                                    <span>{{ \Carbon\Carbon::parse($day['date'])->format('M d, Y') }}</span>
                                    <span class="font-medium">{{ number_format($day['amount'], 2) }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <!-- @if ($daysExceededDailyBudget->count() > 3)
                            <p class="mt-1 text-[11px] text-[#706f6c] dark:text-[#A1A09A]">
                                And {{ $daysExceededDailyBudget->count() - 3 }} more day(s) over budget.
                            </p>
                        @endif -->
                    </div>
                @else
                    <p class="mt-3 text-xs text-[#706f6c] dark:text-[#A1A09A]">
                        No days have exceeded your daily budget in this cycle.
                    </p>
                @endif
            </div>
            <div class="rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] p-4">
                <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] mb-1">This month / year expenses</p>
                <p class="text-sm">
                    <span class="font-semibold">{{ number_format($monthlyExpense, 2) }}</span>
                    <span class="text-[#706f6c] dark:text-[#A1A09A]"> this month</span>
                </p>
                <p class="text-sm">
                    <span class="font-semibold">{{ number_format($yearlyExpense, 2) }}</span>
                    <span class="text-[#706f6c] dark:text-[#A1A09A]"> this year</span>
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] p-4 sm:col-span-2 lg:col-span-1">
                <div class="flex items-center justify-between gap-2 mb-2">
                    <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">Remaining balance by month</p>
                    <form method="GET" action="{{ route('dashboard') }}" class="text-xs">
                        <select
                            name="balance_month"
                            onchange="this.form.submit()"
                            class="rounded-sm border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] px-2 py-1"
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
                <div class="mt-1 rounded-sm border border-dashed border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#f9f9f6] dark:bg-[#1b1b18] px-3 py-2 text-xs space-y-2">
                    <div class="flex justify-between">
                        <span>{{ $balanceMonth->format('M Y') }}</span>
                        <span class="font-semibold">{{ number_format($remainingBalanceByMonth, 2) }}</span>
                    </div>
                    <div class="max-h-40 overflow-y-auto mt-1 border-t border-[#e3e3e0] dark:border-[#3E3E3A] pt-2">
                        @if ($dailyRemainingByMonth->isEmpty())
                            <p class="text-[11px] text-[#706f6c] dark:text-[#A1A09A]">
                                No expenses recorded for this month yet.
                            </p>
                        @else
                            <table class="w-full text-[11px]">
                                <tbody>
                                    @foreach ($dailyRemainingByMonth as $day)
                                        <tr class="flex justify-between">
                                            <td class="pr-2">
                                                {{ \Carbon\Carbon::parse($day['date'])->format('M d') }}
                                            </td>
                                            <td class="text-right">
                                                {{ number_format($day['remaining'], 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2">
                <div class="rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] p-4">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-sm font-medium">Cycle income vs expenses</h2>
                        <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">
                            Daily totals within current cycle
                        </p>
                    </div>
                    <div class="h-64">
                        <canvas id="cycleChart" class="w-full h-full"></canvas>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] p-4">
                    <h2 class="text-sm font-medium mb-3">Quick actions</h2>
                    <div class="space-y-2 text-sm">
                        <a href="{{ route('transactions.create') }}?type=income" class="block px-3 py-2 rounded-sm border border-[#19140035] dark:border-[#3E3E3A] hover:border-black dark:hover:border-white">
                            + Add income
                        </a>
                        <a href="{{ route('transactions.create') }}?type=expense" class="block px-3 py-2 rounded-sm border border-[#19140035] dark:border-[#3E3E3A] hover:border-black dark:hover:border-white">
                            − Add expense
                        </a>
                        <a href="{{ route('categories.index') }}" class="block px-3 py-2 rounded-sm border border-[#19140035] dark:border-[#3E3E3A] hover:border-black dark:hover:border-white">
                            Manage categories
                        </a>
                        <a href="{{ route('settings.cycle.edit') }}" class="block px-3 py-2 rounded-sm border border-[#19140035] dark:border-[#3E3E3A] hover:border-black dark:hover:border-white">
                            Adjust cycle / payday
                        </a>
                    </div>
                </div>

                <div class="rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] p-4 text-sm">
                    <h2 class="text-sm font-medium mb-2">Cycle details</h2>
                    <dl class="space-y-1">
                        <div class="flex justify-between">
                            <dt class="text-[#706f6c] dark:text-[#A1A09A]">Total income</dt>
                            <dd class="font-medium">{{ number_format($totalIncome, 2) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-[#706f6c] dark:text-[#A1A09A]">Total expenses</dt>
                            <dd class="font-medium">{{ number_format($totalExpense, 2) }}</dd>
                        </div>
                        @if ($totalIncome > 0)
                        <div class="flex justify-between pt-1 border-t border-[#e3e3e0] dark:border-[#3E3E3A] mt-2">
                            <dt class="text-[#706f6c] dark:text-[#A1A09A] text-xs">{{ number_format($totalExpense / $totalIncome * 100, 1) }}% of Total Income used</dt>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>
        </div>

        <div class="rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] p-4 space-y-4">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between md:gap-6 gap-4">
                <div class="min-w-0">
                    <h2 class="text-sm font-semibold mb-1.5">Expense analysis</h2>
                    <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] leading-relaxed max-w-md">
                        Filter by date range, main category, and sub category.
                    </p>
                </div>
                <form method="GET" action="{{ route('dashboard') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 text-xs flex-1 min-w-0 lg:max-w-3xl">
                    <div>
                        <label class="block mb-1 font-medium text-[#1b1b18] dark:text-[#e3e3e0]">From</label>
                        <input
                            type="date"
                            name="start_date"
                            value="{{ $filterStartDate }}"
                            class="w-full rounded-sm border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] px-2 py-1.5"
                        >
                    </div>
                    <div>
                        <label class="block mb-1 font-medium text-[#1b1b18] dark:text-[#e3e3e0]">To</label>
                        <input
                            type="date"
                            name="end_date"
                            value="{{ $filterEndDate }}"
                            class="w-full rounded-sm border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] px-2 py-1.5"
                        >
                    </div>
                    <div>
                        <label class="block mb-1 font-medium text-[#1b1b18] dark:text-[#e3e3e0]">Main category</label>
                        <select
                            id="filter_main_category_id"
                            name="main_category_id"
                            class="w-full rounded-sm border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] px-2 py-1.5"
                        >
                            <option value="">All</option>
                            @foreach ($mainCategories as $main)
                                <option value="{{ $main->id }}" @selected($filterMainCategoryId === $main->id)>
                                    {{ $main->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1 font-medium text-[#1b1b18] dark:text-[#e3e3e0]">Sub category</label>
                        <select
                            id="filter_category_id"
                            name="category_id"
                            class="w-full rounded-sm border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] px-2 py-1.5"
                        >
                            <option value="">All</option>
                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    data-main-category-id="{{ $category->main_category_id ?? '' }}"
                                    @selected($filterCategoryId === $category->id)
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end gap-2">
                        <button
                            type="submit"
                            class="px-3 py-1.5 rounded-sm bg-[#1b1b18] text-white border border-black text-xs hover:bg-black"
                        >
                            Apply
                        </button>
                        <a
                            href="{{ route('dashboard') }}"
                            class="px-3 py-1.5 rounded-sm border border-[#19140035] dark:border-[#3E3E3A]"
                        >
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <div>
                    <h3 class="text-xs font-medium mb-2">Expenses by category</h3>
                    <div class="h-64">
                        <canvas id="expenseCategoryPie" class="w-full h-full"></canvas>
                    </div>
                </div>
                <div class="flex flex-col justify-center">
                    <h3 class="text-xs font-medium mb-2">Total expenses (filtered)</h3>
                    <p class="text-3xl font-semibold">
                        {{ number_format($filteredExpenseTotal, 2) }}
                    </p>
                    <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] mt-1">
                        For the selected date range and categories
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] p-4">
            <h2 class="text-sm font-semibold mb-1.5">Income by month</h2>
            <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] mb-4 leading-relaxed">
                Monthly income for the selected date range (use the filters above, then Apply).
            </p>
            <div class="h-64">
                <canvas id="incomeByMonthBar" class="w-full h-full"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

