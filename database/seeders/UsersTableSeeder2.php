<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder2 extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'username' => 'User2',
                'password' => bcrypt('abc123'),
            ],
            [
                'username' => 'User3',
                'password' => bcrypt('abc123'),
            ],
            [
                'username' => 'User4',
                'password' => bcrypt('abc123'),
            ],
        ];
        DB::table('users')->insert($users);
    }
}
