<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Post;
use App\Repositories\PostRepository;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // Define constructor to inject PostRepository
    protected PostRepository $postRepository;
     public function __construct(PostRepository $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    public function index()
    {
         $posts = Post::latest()->paginate(10);
        return response()->json($posts);

    }

      /**
     * Store a newly created resource in storage.
     */
    public function store(PostRequest $request)
    {

        $this->authorize('create', Post::class);

          $validated = $request->validated();
          $validated['user_id'] = auth()->id();

         $post = $this->postRepository->create($validated);

        return response()->json([
            'message' => 'Post created successfully!',
            'post'    => $post
        ], 201);

    }




    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
           $post = Post::findOrFail($id);
    return response()->json([
        'post' => $post
    ], 200);

    }

    /**
     * Show specific Post
     */
    public function showPost(string $id)
    {
         $post = Post::with(['comments', 'category', 'user'])->findOrFail($id);

        return response()->json($post, 200);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
            $post = Post::findOrFail($id);

    return response()->json([
        'post' => $post,
        'message' => 'Edit form data retrieved successfully'
    ], 200);


    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostRequest $request, string $id)
    {
         $post = Post::findOrFail($id);
          $this->authorize('update', $post);

         $validated = $request->validated();
         $post = $this->postRepository->update($id, $validated);

    return response()->json([
        'message' => 'Post updated successfully!',
        'post'    => $post
    ], 200);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);

         $this->authorize('delete', $post);

        $this->postRepository->delete($id);

         return response()->json([
               'message' => 'Post deleted successfully!'
          ], 200);

    }
}
