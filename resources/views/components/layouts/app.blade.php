<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Daily Expense Tracker') }}</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC]">
        <div class="min-h-screen flex flex-col">
            <nav class="border-b border-[#e3e3e0] dark:border-[#3E3E3A] bg-white/80 dark:bg-[#161615]/80 backdrop-blur">
                <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-14">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center justify-center rounded-full bg-[#fff2f2] dark:bg-[#1D0002] w-7 h-7 text-sm font-semibold text-[#f53003] dark:text-[#FF4433]">
                            ₭
                        </span>
                        <a href="{{ route('dashboard') }}" class="font-semibold text-sm">
                            Daily Expense Tracker
                        </a>
                    </div>
                    <div class="flex items-center gap-4 text-sm">
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'font-semibold' : 'text-[#706f6c] dark:text-[#A1A09A]' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('transactions.index') }}" class="{{ request()->routeIs('transactions.*') ? 'font-semibold' : 'text-[#706f6c] dark:text-[#A1A09A]' }}">
                            Transactions
                        </a>
                        <a href="{{ route('main-categories.index') }}" class="{{ request()->routeIs('main-categories.*') ? 'font-semibold' : 'text-[#706f6c] dark:text-[#A1A09A]' }}">
                            Main categories
                        </a>
                        <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'font-semibold' : 'text-[#706f6c] dark:text-[#A1A09A]' }}">
                            Sub categories
                        </a>
                        <a href="{{ route('settings.cycle.edit') }}" class="{{ request()->routeIs('settings.cycle.*') ? 'font-semibold' : 'text-[#706f6c] dark:text-[#A1A09A]' }}">
                            Cycle
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="ml-4">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-sm border border-[#19140035] dark:border-[#3E3E3A] text-xs hover:border-[#1915014a] dark:hover:border-[#62605b]">
                                Log out
                            </button>
                        </form>
                    </div>
                </div>
            </nav>

            <main class="flex-1">
                <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                    @if (session('status'))
                        <div class="mb-4 rounded-md border border-[#19140035] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] px-4 py-3 text-sm">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4 rounded-md border border-[#f53003] text-[#f53003] bg-[#fff2f2] dark:border-[#FF4433] dark:text-[#FF4433] dark:bg-[#1D0002] px-4 py-3 text-sm">
                            <ul class="list-disc list-inside space-y-1">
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
    </body>
</html>

