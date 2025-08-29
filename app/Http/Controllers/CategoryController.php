<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function Add_Category()
    {
        $categories = Category::all();
        $countCategories = Category::count();
        return view("pages.admin-side.create.add_category", compact("categories", "countCategories"));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'gender' => 'required|string|in:Unisex,Men,Women,Kids',
        ]);

        Category::create([
            'category_name' => $validated['category_name'],
            'description' => $validated['description'],
            'gender' => $validated['gender'],
        ]);

        return redirect()->back()->with('success', 'Category added successfully!');
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'gender' => 'required|in:Unisex,Men,Women,Kids',
        ]);

        $category = Category::findOrFail($id);

        $category->update([
            'category_name' => $request->category_name,
            'description' => $request->description,
            'gender' => $request->gender,
        ]);

        return redirect()->back()->with('success', 'Category updated successfully.');
    }
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->back()->with('success', 'Category deleted successfully.');
    }
}
