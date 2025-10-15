<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserImage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = User::factory()->count(10000)->create();
        $userIds = $users->pluck('id')->toArray();

        UserImage::factory()
            ->count(100000)
            ->make()
            ->each(function ($image) use ($userIds) {
                $image->user_id = $userIds[array_rand($userIds)];
                $image->save();
            });
    }
}
