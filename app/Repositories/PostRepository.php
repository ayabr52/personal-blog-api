<?php

namespace App\Repositories;

use App\Models\Post;

class PostRepository
{
    protected Post $model;

    public function __construct(Post $model)
    {
        $this->model = $model;
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function getAllPosts()
    {
        return $this->model->all();
    }

    public function delete($id)
    {
        $post = Post::findOrFail($id);
        return $post->delete();
    }

     public function update($id, array $data)
    {
        $post = Post::findOrFail($id);
        $post->update($data);
        return $post;
    }
}
