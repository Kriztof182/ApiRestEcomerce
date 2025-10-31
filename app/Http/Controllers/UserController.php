<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\CreateUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{

    public function __construct(private UserService $userService) {}
    //
    // public function create(CreateUserRequest $request, UserService $user_service)
    // {
    //     $user = $user_service->create($request->validated());
    //     return response()->json($user, 201);
    // }
    public function findById(int $id)
    {
        $user = $this->userService->findById($id);
        return response()->json($user, 201);
    }
    public function update(int $id, UpdateUserRequest $request)
    {
        $response = $this->userService->update($id, $request);
        return response()->json($response, 200);
    }
}
