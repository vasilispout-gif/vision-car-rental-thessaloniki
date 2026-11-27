<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

/** Στόλος → Κατηγορίες: names and the texts Google reads on each category page (/c/...). */
class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', [
            'categories' => Category::with('parent')->withCount('vehicles')->orderBy('sort_order')->get(),
        ]);
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', ['category' => $category->loadCount('vehicles')]);
    }

    public function update(Request $request, Category $category)
    {
        $category->update($request->validate([
            'name_el' => ['required', 'string', 'max:80'],
            'h1_el' => ['nullable', 'string', 'max:120'],
            'meta_title_el' => ['nullable', 'string', 'max:120'],
            'meta_description_el' => ['nullable', 'string', 'max:200'],
            'intro_el' => ['nullable', 'string', 'max:6000'],
        ]));

        return redirect()->route('admin.categories.index')->with('status', "Η κατηγορία «{$category->name_el}» αποθηκεύτηκε.");
    }
}
