<?php

namespace App\Http\Controllers\API\ForumThread;

use App\Http\Controllers\Controller;
use App\Models\ForumThread;

class IndexController extends Controller
{
    public function __invoke()
    {
        return ForumThread::with('comments.author')->latest()->get();
    }
}
