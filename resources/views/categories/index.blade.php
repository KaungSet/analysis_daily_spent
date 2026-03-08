<x-layouts.app>
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Sub categories</h1>
        <div class="flex items-center gap-2">
            <a href="{{ route('main-categories.index') }}" class="px-3 py-1.5 rounded-sm border border-[#19140035] dark:border-[#3E3E3A] text-sm hover:border-black dark:hover:border-white">
                Main categories
            </a>
            <a href="{{ route('categories.create') }}" class="px-3 py-1.5 rounded-sm border border-[#19140035] dark:border-[#3E3E3A] text-sm hover:border-black dark:hover:border-white">
                + New sub category
            </a>
        </div>
    </div>

    @if ($categories->isEmpty())
        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
            You don’t have any sub categories yet. Start by creating one and optionally assign it to a main category.
        </p>
    @else
        <div class="overflow-hidden rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615]">
            <table class="min-w-full text-sm">
                <thead class="bg-[#FDFDFC] dark:bg-[#0a0a0a] border-b border-[#e3e3e0] dark:border-[#3E3E3A]">
                    <tr>
                        <th class="px-4 py-2 text-left font-medium">Name</th>
                        <th class="px-4 py-2 text-left font-medium">Main category</th>
                        <th class="px-4 py-2 text-left font-medium">Description</th>
                        <th class="px-4 py-2 text-right font-medium w-32">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr class="border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                            <td class="px-4 py-2 align-top">{{ $category->name }}</td>
                            <td class="px-4 py-2 align-top text-[#706f6c] dark:text-[#A1A09A]">
                                {{ $category->mainCategory?->name ?? '—' }}
                            </td>
                            <td class="px-4 py-2 align-top text-[#706f6c] dark:text-[#A1A09A]">
                                {{ $category->description }}
                            </td>
                            <td class="px-4 py-2 align-top text-right space-x-1">
                                <a href="{{ route('categories.edit', $category) }}" class="text-xs underline underline-offset-2">
                                    Edit
                                </a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-[#f53003] dark:text-[#FF4433] underline underline-offset-2" onclick="return confirm('Delete this category?')">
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

