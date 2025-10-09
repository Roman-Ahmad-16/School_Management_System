<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\SchoolClass;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = Teacher::all();
        $classes = SchoolClass::all();

        foreach (range(1, 5) as $i) {
            Subject::create([
                'name' => 'Subject ' . $i,
                'teacher_id' => $teachers->random()->id,
                'class_id' => $classes->random()->id,
            ]);
        }
    }
}
