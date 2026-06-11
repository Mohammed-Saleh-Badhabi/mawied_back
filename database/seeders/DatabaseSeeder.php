<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //seed the root admin

        User::create([

        'name'=>'Admin',
        'phone_number'=>'730086000',
        'email'=>'admin@admin.com',
        'role'=>'admin',
        'password'=>Hash::make('12345678'),
        'is_active'=>true,

        ]);
    }
}
