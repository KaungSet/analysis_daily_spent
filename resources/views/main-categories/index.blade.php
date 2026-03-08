<x-layouts.app>
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Main categories</h1>
        <a href="{{ route('main-categories.create') }}" class="px-3 py-1.5 rounded-sm border border-[#19140035] dark:border-[#3E3E3A] text-sm hover:border-black dark:hover:border-white">
            + New main category
        </a>
    </div>

    @if ($mainCategories->isEmpty())
        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
            You don't have any main categories yet. Create one to group your sub categories.
        </p>
    @else
        <div class="overflow-hidden rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615]">
            <table class="min-w-full text-sm">
                <thead class="bg-[#FDFDFC] dark:bg-[#0a0a0a] border-b border-[#e3e3e0] dark:border-[#3E3E3A]">
                    <tr>
                        <th class="px-4 py-2 text-left font-medium">Name</th>
                        <th class="px-4 py-2 text-left font-medium">Description</th>
                        <th class="px-4 py-2 text-left font-medium">Sub categories</th>
                        <th class="px-4 py-2 text-right font-medium w-32">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mainCategories as $mainCategory)
                        <tr class="border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                            <td class="px-4 py-2 align-top font-medium">{{ $mainCategory->name }}</td>
                            <td class="px-4 py-2 align-top text-[#706f6c] dark:text-[#A1A09A]">
                                {{ $mainCategory->description }}
                            </td>
                            <td class="px-4 py-2 align-top text-[#706f6c] dark:text-[#A1A09A]">
                                {{ $mainCategory->sub_categories_count }} assigned
                            </td>
                            <td class="px-4 py-2 align-top text-right space-x-1">
                                <a href="{{ route('main-categories.edit', $mainCategory) }}" class="text-xs underline underline-offset-2">
                                    Edit
                                </a>
                                <form action="{{ route('main-categories.destroy', $mainCategory) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-[#f53003] dark:text-[#FF4433] underline underline-offset-2" onclick="return confirm('Delete this main category? Sub categories will be unassigned.')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-layouts.app>
