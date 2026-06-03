<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = Role::pluck('id', 'name');
        $users = [
            [
                'name' => 'Smit',
                'email' => 'smit@test.com',
                'password' => Hash::make('123456789'),
                'role_id' => $roles['leader']
            ],
            [
                'name' => 'test1',
                'email' => 'test1@test.com',
                'password' => Hash::make('123456789'),
                'role_id' => $roles['member']
            ],
            [
                'name' => 'test2',
                'email' => 'test2@test.com',
                'password' => Hash::make('123456789'),
                'role_id' => $roles['member']
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
