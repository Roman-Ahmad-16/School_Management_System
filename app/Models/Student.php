<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    public function class()
    {
        return $this->belongsTo(SchoolClass::class , 'class_id');
    }

    public function mark()
    {
        return $this->hasMany(Mark::class);
    }
    
    public function attendence()
    {
        return $this->hasMany(Attendance::class);
    }
}
