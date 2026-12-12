<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('articles')
            ->orderBy('name')
            ->get();

        return view('admin.categories', [
            'categories' => $categories,
        ]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $name = $request->validated('name');
        $category = Category::create([
            'name' => $name,
            'slug' => $this->generateUniqueSlug($name),
        ]);

        ActivityLogger::log(
            'category.created',
            "Menambahkan kategori baru \"{$category->name}\".",
            $request->user()
        );

        return back()->with('success', "Kategori \"{$category->name}\" berhasil ditambahkan.");
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $oldName = $category->name;
        $newName = $request->validated('name');

        $category->update([
            'name' => $newName,
            'slug' => $this->generateUniqueSlug($newName, $category->id),
        ]);

        ActivityLogger::log(
            'category.updated',
            "Mengubah kategori \"{$oldName}\" menjadi \"{$category->name}\".",
            $request->user()
        );

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        if ($category->articles()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki artikel terkait.');
        }

        $name = $category->name;
        $category->delete();

        ActivityLogger::log(
            'category.deleted',
            "Menghapus kategori \"{$name}\".",
            $request->user()
        );

        return back()->with('success', "Kategori \"{$name}\" berhasil dihapus.");
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'kategori';
        $slug = $base;
        $counter = 1;

        while (
            Category::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
