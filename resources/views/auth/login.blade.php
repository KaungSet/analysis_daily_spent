@php use Illuminate\Support\Facades\Route; @endphp

<x-layouts.app>
    <div class="max-w-md mx-auto">
        <h2 class="text-xl font-semibold mb-4">Log in</h2>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm mb-1">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="w-full rounded-sm border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] px-3 py-2 text-sm"
                >
            </div>

            <div>
                <label for="password" class="block text-sm mb-1">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    class="w-full rounded-sm border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] px-3 py-2 text-sm"
                >
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2">
                    <input
                        type="checkbox"
                        name="remember"
                        class="rounded-sm border border-[#e3e3e0] dark:border-[#3E3E3A]"
                    >
                    <span>Remember me</span>
                </label>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="text-[#f53003] dark:text-[#FF4433] underline underline-offset-4">
                        Create account
                    </a>
                @endif
            </div>

            <div>
                <button
                    type="submit"
                    class="w-full px-4 py-2 rounded-sm bg-[#1b1b18] text-white text-sm border border-black hover:bg-black"
                >
                    Log in
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>

