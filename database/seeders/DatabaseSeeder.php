<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Student::factory()->count(3)->create();
        Course::factory()->count(5)->create();

        $this->call(EnrollmentSeeder::class);
    }
}
