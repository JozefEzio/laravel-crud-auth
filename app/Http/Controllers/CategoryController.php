<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\Catch_;

class CategoryController extends Controller
{
    //
    public function index()
    {
        $categories = Category::orderBy('created_at', 'desc')->paginate(5);
        return view('category.index', ['categories' => $categories]);
    }

    public function create()
    {
        return view('category.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:10',
            'description' => 'required|string|max:255',
            'status' => 'required|boolean',
        ]);
        Category::create($validated);
        return redirect()->route('category.index')
            ->with('success', 'Category created successfully!');
    }

    public function show($id)
    {
        $category = Category::findOrFail($id);
        return view('category.show', ['category' => $category]);
    }

    public function edit(Category $category)
    {
        return view('category.edit', compact('category'));
    }
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:10',
            'description' => 'required|string|max:255',
            'status' => 'required|boolean',
        ]);
        $category->update($validated);
        return redirect()->route('category.index')->with('success', 'Category updated successfully!');
    }
    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('category.index')->with('success', 'Category deleted successfully!');
    }

    public function toggleStatus(Category $category)
    {
        $category->status = !$category->status;
        $category->save();

        return back()->with('success', 'Category status updated!');
    }
}
