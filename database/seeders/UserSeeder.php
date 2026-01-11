<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Insert users
        DB::table('users')->insert([
            [
                'email' => 'admin@gmail.com',
                'roles' => 'admin',
                'password' => Hash::make('admin'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'email' => 'staff1@gmail.com',
                'roles' => 'staff',
                'password' => Hash::make('staff'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'email' => 'staff2@gmail.com',
                'roles' => 'staff',
                'password' => Hash::make('staff'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'email' => 'customer@gmail.com',
                'roles' => 'customer',
                'password' => Hash::make('customer'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Insert admins
        DB::table('admins')->insert([
            [
                'name' => 'Admin',
                'address' => 'Tulungagung, East Java',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Insert staff
        DB::table('staff')->insert([
            [
                'name' => 'Ifa',
                'phone' => '08123456',
                'user_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dina',
                'phone' => '085654321',
                'user_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Insert customers
        DB::table('customers')->insert([
            [
                'name' => 'Customer',
                'phone' => '08123456',
                'address' => 'Tulungagung, East Java',
                'user_id' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
