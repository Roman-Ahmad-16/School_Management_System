<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SchoolClass extends Model
{
    use SoftDeletes;

    public function teacher() 
    {
        return $this->belongsTo(Teacher::class,'teacher_id');
    }

    public function student() 
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    public function subject()
    {
        return $this->hasMany(Subject::class , 'class_id');
    }

        public function exams()
    {
        return $this->hasMany(Exam::class, 'class_id');
    }
}
