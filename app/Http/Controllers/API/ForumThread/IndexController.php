<?php

namespace App\Http\Controllers\API\ForumThread;

use App\Http\Controllers\Controller;
use App\Models\ForumThread;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class IndexController extends Controller
{
    public function __invoke()
    {
 
        $threads = ForumThread::with('comments')->latest()->get();
        // $ids = implode(',', $comments->pluck('mom_id')->toArray());
        $ids = $threads->pluck('mom_id')->toArray();

        $users = DB::connection('auth_db')
            ->table('users')
            ->addSelect("id", "name", "avatar")
            ->whereIn('id', $ids)
            ->get();

        $usersById = collect($users)->keyBy('id');
        $threads->each(function ($thread) use ($usersById) {
            $thread->author = $usersById->get($thread->mom_id);
        });

        $comments_ids = $threads->pluck('comments.*.mom_id')->flatten()->toArray();
        // dd($comments_ids);
        $comments_users = DB::connection('auth_db')
            ->table('users')
            ->addSelect("id", "name", "avatar")
            ->whereIn('id', $comments_ids)
            ->get();

        // dd($comments_users);
        $comments_usersById = collect($comments_users)->keyBy('id');

        $threads->each(function ($thread) use ($comments_usersById) {
            $thread->comments->each(function ($comment) use ($comments_usersById) {
                $comment->author = $comments_usersById->get($comment->mom_id);
            });
        });

        return $threads;
    }
}
