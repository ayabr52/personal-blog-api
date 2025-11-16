<?php

namespace App\Repositories;
use App\Models\Category;

Class CategoryRepository
{
    protected Category $model;

    public function __construct()
    {
        $this->model = new Category();
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }


    public function getAllCategory()
    {
        return $this->model->all();
    }
}
