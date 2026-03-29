<x-layouts.app>
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h1 class="h5 fw-semibold mb-3">Edit main category</h1>

                    <form method="POST" action="{{ route('main-categories.update', $mainCategory) }}" class="vstack gap-3">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="form-label small mb-1">Name</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name', $mainCategory->name) }}"
                    required
                    class="form-control"
                >
            </div>

            <div>
                <label for="description" class="form-label small mb-1">Description (optional)</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    class="form-control"
                >{{ old('description', $mainCategory->description) }}</textarea>
            </div>

            <div class="d-flex justify-content-between align-items-center pt-2">
                <a href="{{ route('main-categories.index') }}" class="btn btn-link px-0">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    Update main category
                </button>
            </div>
        </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
