<?php

namespace App\Http\Controllers;

use App\Models\MainCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MainCategoryController extends Controller
{
    public function index(): View
    {
        $mainCategories = MainCategory::where('user_id', Auth::id())
            ->withCount('subCategories')
            ->orderBy('name')
            ->get();

        return view('main-categories.index', compact('mainCategories'));
    }

    public function create(): View
    {
        return view('main-categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        MainCategory::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('main-categories.index')
            ->with('status', 'Main category created successfully.');
    }

    public function edit(MainCategory $mainCategory): View
    {
        $this->authorizeMainCategory($mainCategory);

        return view('main-categories.edit', compact('mainCategory'));
    }

    public function update(Request $request, MainCategory $mainCategory): RedirectResponse
    {
        $this->authorizeMainCategory($mainCategory);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $mainCategory->update($validated);

        return redirect()
            ->route('main-categories.index')
            ->with('status', 'Main category updated successfully.');
    }

    public function destroy(MainCategory $mainCategory): RedirectResponse
    {
        $this->authorizeMainCategory($mainCategory);

        $mainCategory->subCategories()->update(['main_category_id' => null]);
        $mainCategory->delete();

        return redirect()
            ->route('main-categories.index')
            ->with('status', 'Main category deleted.');
    }

    protected function authorizeMainCategory(MainCategory $mainCategory): void
    {
        abort_unless($mainCategory->user_id === Auth::id(), 403);
    }
}
