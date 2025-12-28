<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserInfoResource;
use App\Services\UserService;
use App\Services\HelperClasses\ApiResponse;

class UserController extends Controller
{

    public function __construct(public UserService $userService) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return ApiResponse::sendResponse(UserInfoResource::collection($this->userService->index())->response()->getData(), 'List of users', 200);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return ApiResponse::sendResponse(new UserInfoResource($this->userService->show($id)), 'Retrieve user', 200);
    }
}
