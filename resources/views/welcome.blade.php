@php use Illuminate\Support\Facades\Route; @endphp

<x-layouts.app>
    <div class="text-center py-5">
        <h1 class="display-6 fw-semibold mb-2">Daily Expense Tracker</h1>
        <p class="text-body-secondary mb-4">
            Track income and expenses, monitor your daily budget allowance, and review your spending patterns.
        </p>

        <div class="d-flex justify-content-center gap-2 flex-wrap">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                    Go to dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">
                    Log in
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-outline-secondary">
                        Register
                    </a>
                @endif
            @endauth
        </div>
    </div>
</x-layouts.app>
