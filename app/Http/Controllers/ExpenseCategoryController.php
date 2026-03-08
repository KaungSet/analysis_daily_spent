<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use App\Models\MainCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExpenseCategoryController extends Controller
{
    public function index(): View
    {
        $categories = ExpenseCategory::where('user_id', Auth::id())
            ->with('mainCategory')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function create(): View
    {
        $mainCategories = MainCategory::where('user_id', Auth::id())
            ->orderBy('name')
            ->get();

        return view('categories.create', compact('mainCategories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'main_category_id' => ['nullable', Rule::exists('main_categories', 'id')->where('user_id', Auth::id())],
        ]);

        ExpenseCategory::create([
            'user_id' => Auth::id(),
            'main_category_id' => $validated['main_category_id'] ?? null,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('status', 'Sub category created successfully.');
    }

    public function edit(ExpenseCategory $category): View
    {
        $this->authorizeCategory($category);

        $mainCategories = MainCategory::where('user_id', Auth::id())
            ->orderBy('name')
            ->get();

        return view('categories.edit', compact('category', 'mainCategories'));
    }

    public function update(Request $request, ExpenseCategory $category): RedirectResponse
    {
        $this->authorizeCategory($category);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'main_category_id' => ['nullable', Rule::exists('main_categories', 'id')->where('user_id', Auth::id())],
        ]);

        $category->update([
            'main_category_id' => $validated['main_category_id'] ?? null,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('status', 'Sub category updated successfully.');
    }

    public function destroy(ExpenseCategory $category): RedirectResponse
    {
        $this->authorizeCategory($category);

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('status', 'Category deleted.');
    }

    protected function authorizeCategory(ExpenseCategory $category): void
    {
        abort_unless($category->user_id === Auth::id(), 403);
    }
}

