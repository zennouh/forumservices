<?php

namespace App\Http\Controllers\API\ForumThread;

use App\Http\Controllers\Controller;
use App\Models\ForumComment;
use App\Models\ForumThread;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;

class DeleteController extends Controller
{
    public function __invoke(ForumThread $thread)
    {

        $isDeleteIt = $thread->delete();

        if (!$isDeleteIt) {
            return response()->json([
                'message' => 'Failed to delete the thread'
            ], 500);
        }

        return response()->json([
            'message' => 'Thread deleted successfully'
        ], 200);
    }
}
