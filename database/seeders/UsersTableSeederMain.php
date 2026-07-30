<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsersTableSeederMain extends Seeder
{
    /**
     * Run the database seeds.
     */
    // quando apaga tudo 
    //  ./vendor/bin/sail artisan migrate:refresh --seed --seeder=UsersTableSeederMain

    public function run(): void
    {
        $this->call([
            UsersTableSeeder1::class,
            UsersTableSeeder2::class,
            UsersTableSeeder3::class,
        ]);
    }
}
