<?php
// app/Http/Controllers/CategoryController.php
namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->paginate(15);
        return view('tenant.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('tenant.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Product Group',
        ]);
        
        $validated['tenant_id'] = auth()->user()->tenant_id;
        Category::create($validated);
        
        return redirect()->route('tenant.categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        return view('tenant.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Product Group',
        ]);
        
        $category->update($validated);
        return redirect()->route('tenant.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->count() > 0) {
            return back()->with('error', 'Cannot delete category with existing products.');
        }
        
        $category->delete();
        return back()->with('success', 'Category deleted successfully.');
    }
}