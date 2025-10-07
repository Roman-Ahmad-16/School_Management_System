<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\softDeletes;

class Teacher extends Model
{
    use softDeletes;

    public function class() 
    {
        return $this->hasMany(SchoolClass::class);
    }

    public function subjects() 
    {
        return $this->hasMany(Subject::class);
    }
}
