@php use Illuminate\Support\Facades\Route; @endphp

<x-layouts.app>
    <div class="row justify-content-center">
        <div class="col-12 col-md-6 col-lg-5">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5 fw-semibold mb-3">Log in</h2>

                    <form method="POST" action="{{ route('login') }}" class="vstack gap-3">
            @csrf

            <div>
                <label for="email" class="form-label small mb-1">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                            class="form-control"
                >
            </div>

            <div>
                <label for="password" class="form-label small mb-1">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                            class="form-control"
                >
            </div>

            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="link-accent text-decoration-underline">
                        Create account
                    </a>
                @endif
            </div>

            <div>
                <button
                    type="submit"
                            class="btn btn-primary w-100"
                >
                    Log in
                </button>
            </div>
        </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>

