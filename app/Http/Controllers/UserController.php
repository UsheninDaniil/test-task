<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateUserRequest;
use App\Http\Requests\UsersDatatableRequest;
use App\Models\User;
use App\Repositories\UserRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    public function __construct(private UserRepositoryInterface $userRepository)
    {
    }

    public function usersList()
    {
        return view('users-list');
    }

    public function createUser()
    {
        return view('create-user');
    }

    public function usersDatatable(UsersDatatableRequest $request)
    {
        return response()->json($this->userRepository->getUsersDatatable($request));
    }

    public function storeUser(CreateUserRequest $request): RedirectResponse
    {
        $this->userRepository->createUser($request);

        return redirect()->back()->with('success', 'A new user was successfully created');
    }
}
