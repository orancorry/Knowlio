<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        User::create([
            'name' => 'Student One',
            'email' => 'student1@test.com',
            'password' => Hash::make('12345678'),
            'role' => 'student',
        ]);

        User::create([
            'name' => 'Student Two',
            'email' => 'student2@test.com',
            'password' => Hash::make('12345678'),
            'role' => 'student',
        ]);

        User::create([
            'name' => 'Student Three',
            'email' => 'student3@test.com',
            'password' => Hash::make('12345678'),
            'role' => 'student',
        ]);


        User::create([
            'name' => 'Educator One',
            'email' => 'educator1@test.com',
            'password' => Hash::make('12345678'),
            'role' => 'educator',
        ]);

        User::create([
            'name' => 'Educator Two',
            'email' => 'educator2@test.com',
            'password' => Hash::make('12345678'),
            'role' => 'educator',
        ]);


        User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);
    }


}
