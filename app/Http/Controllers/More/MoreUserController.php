<?php

declare(strict_types=1);

namespace App\Http\Controllers\More;

use App\Queryable\UserSegmentQueryable;
use App\Queryable\UserInfoQueryable;
use App\Http\Controllers\Controller;

class MoreUserController extends Controller
{
    public function __invoke(UserInfoQueryable $userInfoMoreQueryable, UserSegmentQueryable $userSegmentQueryable)
    {
        return $this->sendResponse(data: [
            'user' => $userInfoMoreQueryable->get(),
            'userSegments' => $userSegmentQueryable->get()
        ]);
    }
}
