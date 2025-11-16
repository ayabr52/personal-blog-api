<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Post;
use App\Repositories\CategoryRepository;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class CategoryController extends Controller
{
// List all categories with their posts
    public function index()
    {
        return response()->json(Category::with('posts')->get());
    }


    public function store(CategoryRequest $request)
    {
        $this->authorize('create', Category::class);
        $validated = $request->validated();
        $category = (new CategoryRepository())->create($validated);

        return response()->json([
            'message' => 'Category created successfully!',
            'category' => $category
        ], 201);
    }

// Show a specific category with its posts
    public function show(string $id)
    {
        $category = Category::with('posts')->findOrFail($id);

        return response()->json($category);
    }

   // Create a post under a specific category
    public function storePost(Request $request, $categoryId)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['category_id'] = $categoryId;

        $post = Post::create($validated);

        return response()->json([
            'message' => 'Post created successfully!',
            'post'    => $post
        ], 201);
    }

    // Update category (for admin only)
    public function update(CategoryRequest $request, $id)
    {
        $category = Category::findOrFail($id);
        $this->authorize('update', $category);

        $validated = $request->validated();
        $category->update($validated);

        return response()->json([
            'message'  => 'Category updated successfully!',
            'category' => $category
        ], 200);
    }

    // Delete category (for admin only)
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $this->authorize('delete', $category);

        $category->delete();

        return response()->json([
            'message' => 'Category deleted successfully!'
        ], 200);
    }
}
