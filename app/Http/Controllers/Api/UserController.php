<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateUserRequest;
use App\Models\User;
use App\Repositories\UserRepositoryInterface;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function __construct(private UserRepositoryInterface $userRepository)
    {
    }

    public function getUsers(): JsonResponse
    {
        try {
            $users = User::withCount('images')
                ->orderBy('images_count', 'desc')
                ->get();

            return response()->json($users);
        } catch (\Exception $e) {
            return response()->json(['error' => 'something went wrong'], 500);
        }
    }

    public function createUser(CreateUserRequest $request): JsonResponse
    {
        try {
            $this->userRepository->createUser($request);

            return response()->json(['message' => 'A new user was successfully created']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'something went wrong'], 500);
        }
    }
}
