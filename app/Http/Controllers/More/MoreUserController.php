<?php

declare(strict_types=1);

namespace App\Http\Controllers\More;

use App\Queryable\UserInfoMoreQueryable;
use App\Http\Controllers\Controller;

class MoreUserController extends Controller
{
    public function __invoke(UserInfoMoreQueryable $userInfoMoreQueryable)
    {
        return $this->sendResponse(data: [
            'user' => $userInfoMoreQueryable->get(),
        ]);
    }
}
