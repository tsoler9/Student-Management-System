<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::factory()->create([
            'name' => 'Teejay Soler',
            'email' => 'solerteejaybryan@gmail.com',
            'role' => 'admin',
        ]);

        // Create the 3 default courses
        Course::create([
            'code' => 'BSIT',
            'name' => 'Bachelor of Science in Information Technology',
        ]);

        Course::create([
            'code' => 'BSCS',
            'name' => 'Bachelor of Science in Computer Science',
        ]);

        Course::create([
            'code' => 'BSEMC',
            'name' => 'Bachelor of Science in Entertainment and Multimedia Computing',
        ]);

        // Seed 30 fake students
        $this->call(StudentSeeder::class);
    }
}