<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForumThread extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'content', 'mom_id'];

    public function author()
    {
        return $this->belongsTo(User::class, 'mom_id');
    }

    public function comments()
    {
        return $this->hasMany(ForumComment::class, 'thread_id');
    }
}
