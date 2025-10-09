<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\SchoolClass;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $classes = SchoolClass::all();

        foreach (range(1, 5) as $i) {
            Student::create([
                'name' => 'Student ' . $i,
                'email' => 'student' . $i . '@mail.com',
                'roll_number' => 'R00' . $i, // 👈 add this line
                'class_id' => $classes->random()->id,
            ]);
        }

    }
}
