<x-layouts.app>
    <div class="max-w-md">
        <h1 class="text-xl font-semibold mb-4">Edit sub category</h1>

        <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="main_category_id" class="block text-sm mb-1">Main category (optional)</label>
                <select
                    id="main_category_id"
                    name="main_category_id"
                    class="w-full rounded-sm border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] px-3 py-2 text-sm"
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
                <label for="name" class="block text-sm mb-1">Name</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name', $category->name) }}"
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
                >{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="flex items-center justify-between">
                <a href="{{ route('categories.index') }}" class="text-sm underline underline-offset-2">Cancel</a>
                <button
                    type="submit"
                    class="px-4 py-2 rounded-sm bg-[#1b1b18] text-white text-sm border border-black hover:bg-black"
                >
                    Update sub category
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>

