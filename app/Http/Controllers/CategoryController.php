<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

use App\Traits\CanProcessImages;

class CategoryController extends Controller
{
    use CanProcessImages;

    public function index()
    {
        $adminId = auth()->user()->role === 'admin' ? auth()->id() : auth()->user()->admin_id;
        $categories = Category::withCount('products')->where('admin_id', $adminId)->orderBy('created_at', 'desc')->get();
        $viewPrefix = auth()->user()->role === 'seller' ? 'seller' : 'admin'; 
        return view("$viewPrefix.categories", compact('categories'));
    }

    public function publicIndex()
    {
        $categories = Category::withCount('products')->get();
        return view('categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $name = $validated['name'];

        $imageUrl = $this->processImage(
            $request->file('image'),
            'categories/img',
            $name
        );

        $adminId = auth()->user()->role === 'admin'
            ? auth()->id()
            : auth()->user()->admin_id;

        $category = Category::create([
            'admin_id' => $adminId,
            'name' => $name,
            'dp_img_url' => $imageUrl,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Category added successfully!',
            'category' => $category
        ]);
    }

    public function update(Request $request, $id)
    {
        $adminId = auth()->id();

        $category = Category::where('admin_id', $adminId)
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $category->name = $validated['name'];

        if ($request->hasFile('image')) {
            $category->dp_img_url = $this->processImage(
                $request->file('image'),
                'categories/img',
                $validated['name']
            );
        }

        $category->save();

        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully!',
            'category' => $category
        ]);
    }

    public function destroy($id)
    {
        $category = Category::where('admin_id', auth()->id())
            ->findOrFail($id);

        if ($category->products()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete this category because it contains products.'
            ], 422);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully!'
        ]);
    }
}
