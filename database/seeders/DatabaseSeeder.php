<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with one user per role.
     */
    public function run(): void
    {
        $this->call([
            FormationSeeder::class,
            TeacherSeeder::class,
            StudentSeeder::class,
        ]);

        // Admin
        User::create([
            'name'     => 'Admin Système',
            'email'    => 'admin@studyspace.fr',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Additional admins
        User::factory(5)->admin()->create();

        // Additional teachers
        User::factory(20)->teacher()->create();

        // Additional students
        User::factory(100)->student()->create();
    }
}
