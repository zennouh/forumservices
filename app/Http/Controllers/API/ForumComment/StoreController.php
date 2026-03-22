<?php

namespace App\Http\Controllers\API\ForumComment;

use App\Http\Controllers\Controller;
use App\Models\ForumComment;
use App\Models\ForumThread;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoreController extends Controller
{
    public function __invoke(Request $request, $threadId)
    {
        $request->validate(['content' => 'required|string']);

        $thread = ForumThread::findOrFail($threadId);

        $comment = ForumComment::create([
            'content' => $request->input('content'),
            'mom_id' => $request->input('mom_id'),
            'thread_id' => $thread->id,
        ]);

        return response()->json($comment, 201);
    }
}
