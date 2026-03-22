<?php

namespace App\Http\Controllers\API\ForumThread;

use App\Http\Controllers\Controller;
use App\Models\ForumThread;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoreController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'mom_id' => 'required|integer',
        ]);

        $thread = ForumThread::create([
            'title' => $request->input('title'),
            'content' => $request->input('content'),
            'mom_id' => $request->input('mom_id'),
        ]);

        // return response()->json($thread->load('author'));
        return response()->json($thread);
    }
}
