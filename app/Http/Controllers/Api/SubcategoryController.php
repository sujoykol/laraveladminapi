<?php

namespace App\Http\Controllers\Api;

use App\Models\Subcategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class SubcategoryController extends Controller
{
    // List with filter
    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = Subcategory::with('category');

        if ($status !== null) {
            $query->where('status', $status);
        }

        return response()->json($query->paginate(10));
    }

    // Store
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'status' => 'boolean',
        ]);

        $subcategory = Subcategory::create($validated);

        return response()->json($subcategory, 201);
    }

    // Show
    public function show($id)
    {
        $subcategory = Subcategory::with('category')->findOrFail($id);
        return response()->json($subcategory);
    }

    // Update
    public function update(Request $request, $id)
    {
        $subcategory = Subcategory::findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'exists:categories,id',
            'name' => 'string|max:255',
            'status' => 'boolean',
        ]);

        $subcategory->update($validated);

        return response()->json($subcategory);
    }

    // Delete
    public function destroy($id)
    {
        $subcategory = Subcategory::findOrFail($id);
        $subcategory->delete();

        return response()->json(['message' => 'Subcategory deleted']);
    }
}
