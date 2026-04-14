<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('test1234'),
                'role' => 'GUEST',
            ]
        );

        User::firstOrCreate(
            ['email' => 'staff@gmail.com'],
            [
                'name' => 'Staff User',
                'password' => Hash::make('staff1234'),
                'role' => 'STAFF',
            ]
        );

        User::firstOrCreate(
            ['email' => 'head_staff@gmail.com'],
            [
                'name' => 'Head Staff',
                'password' => Hash::make('head_staff1234'),
                'role' => 'HEAD_STAFF',
            ]
        );

        User::firstOrCreate(
            ['email' => 'fadlan@gmail.com'],
            [
                'name' => 'Fadlan',
                'password' => Hash::make('fadlan1234'),
                'role' => 'HEAD_STAFF',
            ]
        );


    }
}
