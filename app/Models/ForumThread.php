<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForumThread extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'content', 'mom_id'];

    

    public function comments()
    {
        return $this->hasMany(ForumComment::class, 'thread_id');
    }
    public function likes()
    {
        return $this->hasMany(Like::class, "forum_thread_id");
    }
}
