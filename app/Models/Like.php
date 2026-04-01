<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    

    protected $fillable = ['forum_thread_id', 'mom_id'];

    public function forumThread()
    {
        return $this->belongsTo(ForumThread::class, 'forum_thread_id');
    }

}
