<?php

namespace App\Http\Controllers\API\ForumThread;

use App\Http\Controllers\Controller;
use App\Models\ForumThread;

class ShowController extends Controller
{
    public function __invoke($id)
    {
        return ForumThread::with('comments.author')->findOrFail($id);
    }
}
