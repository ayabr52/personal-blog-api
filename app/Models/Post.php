<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{

    protected $fillable = ['title', 'body', 'user_id', 'category_id', 'published_at'];

    // Posts belong to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Posts belong to Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Post has many Comments
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    
}
