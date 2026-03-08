<x-layouts.app>
    <div class="max-w-md">
        <h1 class="text-xl font-semibold mb-4">Cycle / payday settings</h1>

        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] mb-4">
            Choose the day of the month you usually get paid.
            Your budgeting cycle will automatically run from that day to the same day next month.
        </p>

        <form method="POST" action="{{ route('settings.cycle.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="payday_day_of_month" class="block text-sm mb-1">Payday (day of month)</label>
                <select
                    id="payday_day_of_month"
                    name="payday_day_of_month"
                    class="w-full rounded-sm border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] px-3 py-2 text-sm"
                >
                    @for ($day = 1; $day <= 31; $day++)
                        <option value="{{ $day }}" @selected(old('payday_day_of_month', $paydayDay) == $day)>
                            {{ $day }}
                        </option>
                    @endfor
                </select>
                <p class="mt-1 text-xs text-[#706f6c] dark:text-[#A1A09A]">
                    Your cycle runs from this day to the day before the next same date (e.g. 8th → Mar 8 – Apr 7).
                </p>
            </div>

            <div class="flex items-center justify-between">
                <span class="text-xs text-[#706f6c] dark:text-[#A1A09A]">
                    Current cycle:
                    {{ $currentCycleStart->format('M d, Y') }} – {{ $currentCycleEnd->format('M d, Y') }}
                </span>

                <button
                    type="submit"
                    class="px-4 py-2 rounded-sm bg-[#1b1b18] text-white text-sm border border-black hover:bg-black"
                >
                    Save payday
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>

