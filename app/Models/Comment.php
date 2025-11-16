<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{


    protected $fillable = [
        'body',
        'post_id',
        'user_id',
        'status',
    ];

    // relation with Post
    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    // Relation with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
