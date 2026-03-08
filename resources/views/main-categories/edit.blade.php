<x-layouts.app>
    <div class="max-w-md">
        <h1 class="text-xl font-semibold mb-4">Edit main category</h1>

        <form method="POST" action="{{ route('main-categories.update', $mainCategory) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm mb-1">Name</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name', $mainCategory->name) }}"
                    required
                    class="w-full rounded-sm border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] px-3 py-2 text-sm"
                >
            </div>

            <div>
                <label for="description" class="block text-sm mb-1">Description (optional)</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    class="w-full rounded-sm border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] px-3 py-2 text-sm"
                >{{ old('description', $mainCategory->description) }}</textarea>
            </div>

            <div class="flex items-center justify-between">
                <a href="{{ route('main-categories.index') }}" class="text-sm underline underline-offset-2">Cancel</a>
                <button
                    type="submit"
                    class="px-4 py-2 rounded-sm bg-[#1b1b18] text-white text-sm border border-black hover:bg-black"
                >
                    Update main category
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
