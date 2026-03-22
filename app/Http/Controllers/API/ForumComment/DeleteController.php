<?php

namespace App\Http\Controllers\API\ForumComment;

use App\Http\Controllers\Controller;
use App\Models\ForumComment;
use App\Models\ForumThread;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;

class DeleteController extends Controller
{
    public function __invoke(ForumThread $thread, ForumComment $comment)
    {

        $isDeleteIt = $comment->delete();

        if (!$isDeleteIt) {
            return response()->json([
                'message' => 'Failed to delete the comment'
            ], 500);
        }

        return response()->json([
            'message' => 'Comment deleted successfully'
        ], 200);
    }
}
