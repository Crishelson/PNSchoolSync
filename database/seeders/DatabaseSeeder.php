<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'active' => true,
            'must_change_password' => false
        ]);

        User::factory()->create([
            'name' => 'Student User',
            'email' => 'Student@example.com',
            'password' => bcrypt('password'),
            'role' => 'student',
            'active' => true,
            'must_change_password' => false
        ]);

        User::factory()->create([
            'name' => 'Teacher User',
            'email' => 'teacher@example.com',
            'password' => bcrypt('password'),
            'role' => 'teacher',
            'active' => true,
            'must_change_password' => false
        ]);

        User::factory()->create([
            'name' => 'Crishelson Oliveira',
            'email' => 'crishelson.oliveira@example.com',
            'password' => bcrypt('password'),
            'role' => 'student',
            'active' => true,
            'must_change_password' => false
        ]);
    }
}
