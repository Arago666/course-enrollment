<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'student_id' => 1,
                'course_id'  => 2,
                'expires_at' => now()->addDays(14),
            ],
            [
                'student_id' => 2,
                'course_id'  => 3,
                'expires_at' => now()->addDays(30),
            ],
            [
                'student_id' => 2,
                'course_id'  => 5,
                'expires_at' => now()->addDays(7),
            ],
            [
                'student_id' => 3,
                'course_id'  => 4,
                'expires_at' => now()->subWeek(), // истёк неделю назад
            ],
        ];

        foreach ($rows as $row) {
            Enrollment::create($row);
        }
    }
}
