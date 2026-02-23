<?php

namespace App\Services;

use App\Models\Setup\User;

class UserService
{
    public function index()
    {
        return User::isActive()->filter()->paginate()->withQueryString();
    }

    public function show($id)
    {
        return User::isActive()->findOrFail($id);
    }

    public function me()
    {
        return auth('api')->user();
    }
}
