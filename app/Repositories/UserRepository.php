<?php

namespace App\Repositories;

use App\Http\Requests\CreateUserRequest;
use App\Http\Requests\UsersDatatableRequest;
use App\Models\User;

class UserRepository implements UserRepositoryInterface
{
    /**
     * @param CreateUserRequest $request
     * @return void
     */
    public function createUser(CreateUserRequest $request): void
    {
        $user = User::create([
            'name' => $request->get('name'),
            'city' => $request->get('city')
        ]);

        $user->saveImage($request->file('image'));
    }

    /**
     * @param UsersDatatableRequest $request
     * @return array
     */
    public function getUsersDatatable(UsersDatatableRequest $request): array
    {
        $users = User::withCount('images')
            ->skip($request->get('start'))
            ->take($request->get('length'))
            ->orderBy('images_count', 'desc')
            ->get();

        $totalUsers = User::count();

        return [
            'draw' => $request->get('draw'),
            'recordsTotal' => $totalUsers,
            'recordsFiltered' => $totalUsers,
            'data' => $users,
        ];
    }

}
