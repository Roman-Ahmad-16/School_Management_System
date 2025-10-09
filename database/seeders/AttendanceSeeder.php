<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;
use App\Models\Student;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::all();

        foreach (range(1, 5) as $i) {
            Attendance::create([
                'student_id' => $students->random()->id,
                'status' => ['Present', 'Absent', 'Leave'][array_rand(['Present', 'Absent', 'Leave'])],
                'date' => now()->subDays(rand(0, 10)),
            ]);
        }
    }
}
