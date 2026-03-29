<x-layouts.app>
    <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-3">
        <h1 class="h4 fw-semibold mb-0">Sub categories</h1>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('main-categories.index') }}" class="btn btn-outline-secondary btn-sm">
                Main categories
            </a>
            <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">
                + New sub category
            </a>
        </div>
    </div>

    @if ($categories->isEmpty())
        <p class="text-body-secondary">
            You don’t have any sub categories yet. Start by creating one and optionally assign it to a main category.
        </p>
    @else
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Main category</th>
                            <th scope="col">Description</th>
                            <th scope="col" class="text-end" style="width: 160px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td class="fw-semibold">{{ $category->name }}</td>
                            <td class="text-body-secondary">
                                {{ $category->mainCategory?->name ?? '—' }}
                            </td>
                            <td class="text-body-secondary">
                                {{ $category->description }}
                            </td>
                            <td class="text-end">
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-outline-secondary btn-sm">
                                    Edit
                                </a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this category?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</x-layouts.app>

