<?php

use Illuminate\Database\Seeder;
use App\User;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Guardia Uno',
            'email' => 'guardia1@example.com',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'name' => 'Guardia Dos',
            'email' => 'guardia2@example.com',
            'password' => bcrypt('password'),
        ]);

        factory(User::class, 3)->create();
    }
}