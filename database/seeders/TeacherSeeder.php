<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Teacher;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            Teacher::create([
                'name' => 'Teacher ' . $i,
                'email' => 'teacher' . $i . '@school.com',
                'phone' => '0300' . rand(1000000, 9999999),
            ]);
        }
    }
}
