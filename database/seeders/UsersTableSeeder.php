<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1 - add user directly
        // DB::table('users')->insert([
        //     'username' => 'User1',
        //     'password' => bcrypt('abc123'), // password_hash('senha', PASSWORD_DEFAULT);
        // ]);
        // php artisan db:seed --class=UsersTableSeeder
        // php artisan make:seeder UsersTableSeeder1
        // 2 - add more users
        // $users = [
        //     [
        //         'username' => 'User2',
        //         'password' => bcrypt('abc123'),
        //     ],
        //     [
        //         'username' => 'User3',
        //         'password' => bcrypt('abc123'),
        //     ],
        //     [
        //         'username' => 'User4',
        //         'password' => bcrypt('abc123'),
        //     ],
        // ];
        // DB::table('users')->insert($users);

        // 3 - add users with random data
        $users = [];
        for($index = 0; $index < 10; $index++) {
            $users[] = [
                'username' => Str::random(10),
                'password' => bcrypt('abc123'),
                'active' => (bool) rand(0, 1)
            ];
        }
        DB::table('users')->insert($users);
    }
}
