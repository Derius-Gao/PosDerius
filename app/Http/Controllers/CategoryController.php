<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\ActivityLog;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->paginate(15);
        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        Category::create($request->validated());
        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());
        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $current = auth()->user();

        // Admin: hard delete. Superadmin: soft delete.
        if (!($current->isSuperadmin() || $current->isAdmin())) {
            abort(403, 'Unauthorized action.');
        }

        if ($category->products()->count() > 0) {
            return redirect()->route('categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki produk.');
        }

        if ($current->isAdmin()) {
            $deletedId = $category->id;
            $meta = ['name' => $category->name];
            $category->forceDelete();

            ActivityLog::create([
                'action' => 'hard_delete',
                'model_type' => Category::class,
                'model_id' => $deletedId,
                'performed_by' => auth()->id(),
                'meta' => $meta,
            ]);
        } else {
            $category->deleted_by = auth()->id();
            $category->save();
            $category->delete();

            ActivityLog::create([
                'action' => 'soft_delete',
                'model_type' => Category::class,
                'model_id' => $category->id,
                'performed_by' => auth()->id(),
                'meta' => ['name' => $category->name],
            ]);
        }

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
