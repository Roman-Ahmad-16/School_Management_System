<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SchoolClass;
use App\Models\Teacher;

class SchoolClassSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = Teacher::all();

        foreach (range(1, 5) as $i) {
            SchoolClass::create([
                'name' => 'Class ' . $i,
                'teacher_id' => $teachers->random()->id,
            ]);
        }
    }
}
