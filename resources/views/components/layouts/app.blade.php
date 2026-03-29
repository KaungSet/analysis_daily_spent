<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Daily Expense Tracker') }}</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('app.css') }}">
    </head>
    <body>
        <div class="min-vh-100 d-flex flex-column">
            <nav class="navbar navbar-expand-lg border-bottom bg-body-tertiary">
                <div class="container-lg">
                    <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
                        <span class="app-brand-badge">₭</span>
                        Daily Expense Tracker
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#appNavbar" aria-controls="appNavbar" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="appNavbar">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link @if(request()->routeIs('dashboard')) active fw-semibold @endif" href="{{ route('dashboard') }}">
                                    Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link @if(request()->routeIs('transactions.*')) active fw-semibold @endif" href="{{ route('transactions.index') }}">
                                    Transactions
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link @if(request()->routeIs('main-categories.*')) active fw-semibold @endif" href="{{ route('main-categories.index') }}">
                                    Main categories
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link @if(request()->routeIs('categories.*')) active fw-semibold @endif" href="{{ route('categories.index') }}">
                                    Sub categories
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link @if(request()->routeIs('settings.cycle.*')) active fw-semibold @endif" href="{{ route('settings.cycle.edit') }}">
                                    Cycle
                                </a>
                            </li>
                        </ul>

                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="themeToggle">
                                Toggle theme
                            </button>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    Log out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>

            <main class="flex-grow-1">
                <div class="container-lg py-4">
                    @if (session('status'))
                        <div class="alert alert-info mb-3" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger mb-3" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </main>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            (function () {
                const root = document.documentElement;
                const key = 'app.theme';
                const saved = localStorage.getItem(key);
                if (saved === 'light' || saved === 'dark') {
                    root.setAttribute('data-bs-theme', saved);
                }

                const btn = document.getElementById('themeToggle');
                if (!btn) return;
                btn.addEventListener('click', () => {
                    const current = root.getAttribute('data-bs-theme') === 'light' ? 'light' : 'dark';
                    const next = current === 'dark' ? 'light' : 'dark';
                    root.setAttribute('data-bs-theme', next);
                    localStorage.setItem(key, next);
                });
            })();
        </script>
    </body>
</html>

