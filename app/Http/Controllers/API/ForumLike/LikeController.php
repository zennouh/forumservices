<?php

namespace App\Http\Controllers\API\ForumLike;

use App\Http\Controllers\Controller;
use App\Models\Like;
use Illuminate\Http\Request;
use Termwind\Components\Li;

class LikeController extends Controller
{
    public function __invoke(Request $request, int $threadId)
    {
        $request->validate([
            'mom_id' => 'required|integer',
        ]);

        $like = Like::where('forum_thread_id', $threadId)
            ->where('mom_id', (int) $request->input('mom_id'));
        $likeAlreadyExists = $like
            ->exists();

        if ($likeAlreadyExists) {
            $like->delete();
            return response()->json(['message' => 'Like removed'], 200);
        }

        $like = Like::create([
            'forum_thread_id' => $threadId,
            'mom_id' => $request->input('mom_id'),
        ]);

        return response()->json($like, 201);
    }
}
