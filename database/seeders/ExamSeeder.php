<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Subject;

class ExamSeeder extends Seeder
{
    public function run(): void
    {
        $classes = SchoolClass::all();
        $subjects = Subject::all();

        foreach (range(1, 5) as $i) {
            Exam::create([
                'title' => 'Exam ' . $i, // ✅ changed from 'name' to 'title'
                'exam_date' => now()->addDays($i), // ✅ added valid date
                'class_id' => $classes->random()->id,
                'subject_id' => $subjects->random()->id,
            ]);
        }
    }
}
