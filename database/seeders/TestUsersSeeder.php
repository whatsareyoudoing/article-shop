<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'username' => 'admin',
                'name' => 'Admin Test',
                'role' => 'admin',
                'email' => 'admin@admin.com',
            ],
            [
                'username' => 'editor',
                'name' => 'Editor Test',
                'role' => 'editor',
                'email' => 'editor@editor.com',
            ],
            [
                'username' => 'customer',
                'name' => 'Customer Test',
                'role' => 'customer',
                'email' => 'customer@customer.com',
            ],
        ];

        foreach ($users as $user) {
            User::withTrashed()->updateOrCreate(
                ['username' => $user['username']],
                [
                    'name' => $user['name'],
                    'role' => $user['role'],
                    'email' => $user['email'],
                    'password' => Hash::make(
                        env('TEST_USER_PASSWORD', 'password')
                    ),
                    'deleted_at' => null, // revive kalau pernah kehapus
                ]
            );
        }
    }
}
