<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SchoolClass extends Model
{
    use SoftDeletes;

    public function teacher() 
    {
        return $this->belongsTo(Teacher::class);
    }

    public function student() 
    {
        return $this->hasMany(Student::class);
    }

    public function subject()
    {
        return $this->hasMany(Subject::class);
    }
}
