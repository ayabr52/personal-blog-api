<?php
namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\Comment;
use App\Repositories\CommentRepository;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CommentController extends Controller
{

     use AuthorizesRequests;

     // Define constructor to inject CommentRepository
    protected CommentRepository $commentRepository;

    public function __construct(CommentRepository $commentRepository)
    {
        $this->commentRepository = $commentRepository;
    }

    // Store a newly created comment
    public function store(CommentRequest $request)
    {
         $this->authorize('create', Comment::class);
        $validated = $request->validated();
        $validated['user_id'] = auth()->id();

        $comment = $this->commentRepository->create($validated);

        return response()->json([
            'message' => 'Comment added successfully!',
            'comment' => $comment
        ], 201);
    }

    // Display comments for a specific post
    public function index($postId)
    {
        $comments = $this->commentRepository->getCommentsByPost($postId);

        return response()->json($comments);
    }

    // Show all comments with user and post details (admin only)
    public function showall()
    {
       $this->authorize('viewAny', Comment::class);

       $comments = Comment::with(['user', 'post'])->latest()->paginate(10);

         return response()->json($comments, 200);
    }

/**
 * delete User's comments
 */
     public function destroy($id)
    {

        $comment = Comment::findOrFail($id);

          $this->authorize('delete', $comment);

          $comment->delete();

    return response()->json(['message' => 'Comment deleted successfully']);
    }


    // Approve a comment (admin only)
    public function approve(string $id)
{
    $comment = Comment::findOrFail($id);

    $this->authorize('update', $comment);

    $comment->status = 'approved';
    $comment->save();

    return response()->json([
        'message' => 'Comment approved successfully!',
        'comment' => $comment
    ], 200);
}

}

