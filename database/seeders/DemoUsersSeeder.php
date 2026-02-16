<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run()
    {
        $users = [

            [
                'name' => 'Ahmed Ali',
                'email' => 'ahmed@test.com',
                'xp' => 120,
                'streak' => 3,
                'level' => 1,
                'role' => 'student'
            ],

            [
                'name' => 'Sara Mohamed',
                'email' => 'sara@test.com',
                'xp' => 450,
                'streak' => 7,
                'level' => 4,
                'role' => 'student'
            ],

            [
                'name' => 'Omar Hassan',
                'email' => 'omar@test.com',
                'xp' => 980,
                'streak' => 12,
                'level' => 8,
                'role' => 'student'
            ],

            [
                'name' => 'Main Instructor',
                'email' => 'instructor@test.com',
                'xp' => 0,
                'streak' => 0,
                'level' => 0,
                'role' => 'instructor'
            ],

        ];

        foreach ($users as $user) {

            User::updateOrCreate(
                ['email' => $user['email']], // Prevent duplicate
                [
                    'name' => $user['name'],
                    'password' => Hash::make('123456'),
                    'xp' => $user['xp'],
                    'streak' => $user['streak'],
                    'level' => $user['level'],
                    'role' => $user['role'],
                    'subject' => 'English',
                    'is_active' => true,
                ]
            );
        }
    }
}
