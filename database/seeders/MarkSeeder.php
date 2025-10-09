<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mark;
use App\Models\Exam;
use App\Models\Student;

class MarkSeeder extends Seeder
{
    public function run(): void
    {
        $exams = Exam::all();
        $students = Student::all();

        foreach (range(1, 5) as $i) {
            Mark::create([
                'exam_id' => $exams->random()->id,
                'student_id' => $students->random()->id,
                'marks_obtained' => rand(50, 100), // ✅ correct column name
            ]);
        }
    }
}
