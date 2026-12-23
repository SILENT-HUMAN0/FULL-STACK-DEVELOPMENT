<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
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
        $this->call(AdminSeeder::class);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        Course::create([
            'name' => 'Laravel Basics',
            'duration' => '6 weeks',
            'fee' => 5000,
            'difficulty' => 'Beginner',
            'user_id' => $admin->id,
        ]);
        Course::create([
            'name' => 'Advanced Laravel',
            'duration' => '10 weeks',
            'fee' => 7500,
            'difficulty' => 'Advanced',
            'user_id' => $admin->id,
        ]);

        for ($i = 1; $i <= 15; $i++) {
            Student::create([
                'name' => "Student {$i}",
                'email' => "student{$i}@example.com",
                'phone' => '98000000'.$i,
            ]);
        }
    }
}
