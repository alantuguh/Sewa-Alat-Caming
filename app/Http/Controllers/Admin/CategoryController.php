<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()->withCount('equipment')->orderBy('name')->paginate(10)->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.form');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
        ]);

        $category = Category::query()->create($data);

        Activity::log('category.create', 'Category', $category->id, ['name' => $category->name]);

        return redirect()->route('admin.category.index')->with('success', 'Kategori "'.$category->name.'" berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name,'.$category->id],
        ]);

        $category->update($data);

        Activity::log('category.update', 'Category', $category->id, ['name' => $category->name]);

        return redirect()->route('admin.category.index')->with('success', 'Kategori "'.$category->name.'" berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->equipment()->exists()) {
            return back()->with('error', 'Kategori "'.$category->name.'" masih punya alat. Pindahkan atau hapus alatnya dulu.');
        }

        $name = $category->name;
        $category->delete();

        Activity::log('category.destroy', 'Category', $category->id, ['name' => $name]);

        return redirect()->route('admin.category.index')->with('success', 'Kategori "'.$name.'" dihapus.');
    }
}
