<?php

namespace App\Services;

use App\Models\User;

class UserService
{
    public function index()
    {
        return User::all();
    }

    public function show($id)
    {
        return User::findOrFail($id);
    }

    public function me()
    {
        return auth()->user();
    }
}
