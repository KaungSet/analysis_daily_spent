<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CycleSettingsController extends Controller
{
    public function edit(): View
    {
        $user = Auth::user();

        $today = now()->startOfDay();
        $payday = $user->payday_day_of_month !== null ? (int) $user->payday_day_of_month : null;

        if (! $payday || $payday < 1 || $payday > 31) {
            $currentCycleStart = $today->copy()->startOfMonth();
            $currentCycleEnd = $today->copy()->endOfMonth();
        } else {
            $daysInMonth = $today->daysInMonth;
            $effectiveDay = min($payday, $daysInMonth);
            $thisMonthPayday = $today->copy()->startOfMonth()->addDays($effectiveDay - 1);

            if ($today->gte($thisMonthPayday)) {
                $currentCycleStart = $thisMonthPayday->copy();
                $currentCycleEnd = $thisMonthPayday->copy()->addMonthNoOverflow()->subDay();
            } else {
                $currentCycleEnd = $thisMonthPayday->copy()->subDay();
                $currentCycleStart = $thisMonthPayday->copy()->subMonthNoOverflow();
            }
        }

        return view('settings.cycle', [
            'user' => $user,
            'paydayDay' => $payday,
            'currentCycleStart' => $currentCycleStart,
            'currentCycleEnd' => $currentCycleEnd,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'payday_day_of_month' => ['required', 'integer', 'between:1,31'],
        ]);

        $user = Auth::user();
        $user->payday_day_of_month = (int) $validated['payday_day_of_month'];
        $user->save();

        return redirect()
            ->route('dashboard')
            ->with('status', 'Cycle settings updated.');
    }
}

