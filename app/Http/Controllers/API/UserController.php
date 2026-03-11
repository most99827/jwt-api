<?php

namespace App\Http\Controllers\API;

use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\UserInfoResource;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Services\UserService;

class UserController extends Controller
{
    public function __construct(public UserService $userService) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->sendResponse(UserInfoResource::collection($this->userService->index())->response()->getData(), ___('List of users'), 200);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return $this->sendResponse(new UserInfoResource($this->userService->show($id)), ___('Retrieve user'), 200);
    }

    public function me()
    {
        return $this->sendResponse(new UserInfoResource($this->userService->me()));
    }

    public function update(UpdateUserRequest $updateUserRequest)
    {
        $user = auth()->user();
        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }
        $filename = $updateUserRequest->file('photo')->store('uploads', 'public');
        $user->update(['photo' => $filename]);
        return $this->sendResponse();
    }
}
