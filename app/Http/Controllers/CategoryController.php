<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\NetworkDevice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('networkDevices')
            ->orderBy('name')
            ->paginate(15);

        return view('categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string|max:500',
            'icon'        => 'nullable|string|max:50',
        ]);

        Category::create($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category "' . $validated['name'] . '" created successfully.');
    }

    public function show(Category $category): View
    {
        $category->loadCount('networkDevices');
        $devices = $category->networkDevices()->latest()->paginate(10);

        return view('categories.show', compact('category', 'devices'));
    }

    public function edit(Category $category): View
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100|unique:categories,name,' . $category->id,
            'description' => 'nullable|string|max:500',
            'icon'        => 'nullable|string|max:50',
        ]);

        $category->update($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category "' . $category->name . '" updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        // Prevent deletion if devices are assigned to this category
        $deviceCount = $category->networkDevices()->count();
        if ($deviceCount > 0) {
            return redirect()
                ->route('categories.index')
                ->with('error', "Cannot delete \"{$category->name}\" — it still has {$deviceCount} device(s) assigned. Reassign or delete those devices first.");
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category "' . $category->name . '" deleted successfully.');
    }
}
