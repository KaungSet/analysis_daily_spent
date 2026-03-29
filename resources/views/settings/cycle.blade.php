<x-layouts.app>
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h1 class="h5 fw-semibold mb-2">Cycle / payday settings</h1>

                    <p class="text-body-secondary mb-3">
            Choose the day of the month you usually get paid.
            Your budgeting cycle will automatically run from that day to the same day next month.
        </p>

                    <form method="POST" action="{{ route('settings.cycle.update') }}" class="vstack gap-3">
            @csrf
            @method('PUT')

            <div>
                <label for="payday_day_of_month" class="form-label small mb-1">Payday (day of month)</label>
                <select
                    id="payday_day_of_month"
                    name="payday_day_of_month"
                            class="form-select"
                >
                    @for ($day = 1; $day <= 31; $day++)
                        <option value="{{ $day }}" @selected(old('payday_day_of_month', $paydayDay) == $day)>
                            {{ $day }}
                        </option>
                    @endfor
                </select>
                <div class="form-text">
                    Your cycle runs from this day to the day before the next same date (e.g. 8th → Mar 8 – Apr 7).
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center pt-2">
                <span class="text-body-secondary small">
                    Current cycle:
                    {{ $currentCycleStart->format('M d, Y') }} – {{ $currentCycleEnd->format('M d, Y') }}
                </span>

                <button type="submit" class="btn btn-primary">
                    Save payday
                </button>
            </div>
        </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>

