<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {   
        $services = Category::all(); // rename variable
        return view('admin.managecategories', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', 'in:0,1'],
        ]);

        Category::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'] ?? 1,
        ]);

        return redirect()->route('managecategories.index')->with('success', 'Category added successfully.');
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', 'in:0,1'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'] ?? $category->status,
        ]);

        return redirect()->route('managecategories.index')->with('success', 'Category updated successfully.');
    }

  public function destroy($id)
{
   
    $category = Category::findOrFail($id);
    $category->delete();

    return redirect()->back()->with('success', 'Service removed successfully');


}
}
