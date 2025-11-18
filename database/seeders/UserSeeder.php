<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        User::create([
            "name" => "Abdulsamod",
            "email" => "absam@gmail.com",
            "password" => "Absam@123",
            "is_seller" => true
        ]);

        User::create([
            "name" => "Alex",
            "email" => "alex@gmail.com",
            "password" => "Alex@123",
            "is_seller" => false
        ]);
    }
}
