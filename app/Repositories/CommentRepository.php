<?php

namespace App\Repositories;
use App\Models\Comment;
use Dom\Comment as DomComment;
use Egulias\EmailValidator\Parser\Comment as ParserComment;

Class CommentRepository
{
    protected Comment $model;

    public function __construct()
    {
        $this->model = new Comment();
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }


        public function getCommentsByPost($postId)
    {
        return $this->model->where('post_id', $postId)->with('user')->get();
    }

    public function getAllUsers()
    {
        return $this->model->all();
    }
}
