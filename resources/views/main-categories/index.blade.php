<x-layouts.app>
    <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-3">
        <h1 class="h4 fw-semibold mb-0">Main categories</h1>
        <a href="{{ route('main-categories.create') }}" class="btn btn-primary btn-sm">
            + New main category
        </a>
    </div>

    @if ($mainCategories->isEmpty())
        <p class="text-body-secondary">
            You don't have any main categories yet. Create one to group your sub categories.
        </p>
    @else
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Description</th>
                            <th scope="col">Sub categories</th>
                            <th scope="col" class="text-end" style="width: 160px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($mainCategories as $mainCategory)
                        <tr>
                            <td class="fw-semibold">{{ $mainCategory->name }}</td>
                            <td class="text-body-secondary">
                                {{ $mainCategory->description }}
                            </td>
                            <td class="text-body-secondary">
                                {{ $mainCategory->sub_categories_count }} assigned
                            </td>
                            <td class="text-end">
                                <a href="{{ route('main-categories.edit', $mainCategory) }}" class="btn btn-outline-secondary btn-sm">
                                    Edit
                                </a>
                                <form action="{{ route('main-categories.destroy', $mainCategory) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this main category? Sub categories will be unassigned.')">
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
