<?php

namespace App\Repositories;

use App\Http\Requests\CreateUserRequest;
use App\Http\Requests\UsersDatatableRequest;

interface UserRepositoryInterface
{
    /**
     * @param CreateUserRequest $request
     * @return void
     */
    public function createUser(CreateUserRequest $request): void;

    /**
     * @param UsersDatatableRequest $request
     * @return array
     */
    public function getUsersDatatable(UsersDatatableRequest $request): array;
}
