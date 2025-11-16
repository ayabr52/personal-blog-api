<?php

namespace App\Repositories;
use App\Models\User;

Class UserRepository
{
    protected User $model;

    public function __construct()
    {
        $this->model = new User();
    }

    public function getAllUsers()
    {
        return $this->model->all();
    }
}
