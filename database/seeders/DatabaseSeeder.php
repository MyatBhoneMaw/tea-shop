<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    protected static ?string $password;
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@example.com',
            'phone' => '09333333333',
            'password' => static::$password ??= Hash::make('password'),
        ]);

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'phone' => '09555555555',
            'password' => static::$password ??= Hash::make('password'),
        ]);

        User::factory()->create([
            'name' => 'Waiter',
            'email' => 'waiter@example.com',
            'phone' => '09888888888',
            'password' => static::$password ??= Hash::make('password'),
        ]);

        User::factory()->create([
            'name' => 'Chef',
            'email' => 'chef@example.com',
            'phone' => '09666666666',
            'password' => static::$password ??= Hash::make('password'),
        ]);
    }
}
