<x-layouts.app>
    <div class="row justify-content-center">
        <div class="col-12 col-md-7 col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5 fw-semibold mb-3">Register</h2>

                    <form method="POST" action="{{ route('register') }}" class="vstack gap-3">
            @csrf

            <div>
                <label for="name" class="form-label small mb-1">Name</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    required
                    autofocus
                            class="form-control"
                >
            </div>

            <div>
                <label for="email" class="form-label small mb-1">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                            class="form-control"
                >
            </div>

            <div class="row g-2">
                <div class="col-12 col-sm-6">
                    <label for="password" class="form-label small mb-1">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                                    class="form-control"
                    >
                </div>

                <div class="col-12 col-sm-6">
                    <label for="password_confirmation" class="form-label small mb-1">Confirm Password</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                                    class="form-control"
                    >
                </div>
            </div>

            <div>
                <button
                    type="submit"
                            class="btn btn-primary w-100"
                >
                    Create account
                </button>
            </div>
        </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>

