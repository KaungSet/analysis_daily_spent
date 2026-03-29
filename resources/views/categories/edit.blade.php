<x-layouts.app>
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h1 class="h5 fw-semibold mb-3">Edit sub category</h1>

                    <form method="POST" action="{{ route('categories.update', $category) }}" class="vstack gap-3">
            @csrf
            @method('PUT')

            <div>
                <label for="main_category_id" class="form-label small mb-1">Main category (optional)</label>
                <select
                    id="main_category_id"
                    name="main_category_id"
                    class="form-select"
                >
                    <option value="">None</option>
                    @foreach ($mainCategories as $main)
                        <option value="{{ $main->id }}" @selected(old('main_category_id', $category->main_category_id) == $main->id)>
                            {{ $main->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="name" class="form-label small mb-1">Name</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name', $category->name) }}"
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
                >{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="d-flex justify-content-between align-items-center pt-2">
                <a href="{{ route('categories.index') }}" class="btn btn-link px-0">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    Update sub category
                </button>
            </div>
        </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>

