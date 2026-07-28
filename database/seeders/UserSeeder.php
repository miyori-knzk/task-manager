<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $test_user = User::factory()->create([
            'name' => 'テストユーザー',
            'email' => 'test@test',
            'password' => Hash::make('password')
        ]);

        User::factory()->count(3)->create();
    }
}
