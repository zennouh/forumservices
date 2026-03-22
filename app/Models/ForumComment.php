<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForumComment extends Model
{
    use HasFactory;

    protected $fillable = ['content', 'mom_id', 'thread_id'];

    // public function author()
    // {
    //     return $this->belongsTo(User::class, 'mom_id');
    // }

    public function thread()
    {
        return $this->belongsTo(ForumThread::class, 'thread_id');
    }
}
