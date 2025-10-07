<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SchoolClass;
use App\Models\Teacher;

class SchoolClassController extends Controller
{
    public function index()
    {
        $schoolClasses = SchoolClass::all();
        return view("admin.class.index", compact("schoolClasses"));
    }

    public function create() 
    {
        $teachers = Teacher::all();
        return view("admin.class.create" , compact('teachers'));
    }

    public function store(Request $request) 
    {
        $schoolClass = new SchoolClass;

        $schoolClass->name= $request->name;
        $schoolClass->teacher_id = $request->teacher_id;

        $schoolClass->save();

        return redirect()->route("class.index");
    }

    public function edit($id) 
    {
        $teachers = Teacher::all();
        $schoolClass = SchoolClass::find($id);
        return view("admin.class.edit", compact("schoolClass" , 'teachers'));
    }

    public function update(Request $request, $id)
    {
        $schoolClass = SchoolClass::find($id);

        $schoolClass->name= $request->name;
        $schoolClass->teacher_id = $request->teacher_id;

        $schoolClass->save();

        return redirect()->route("class.index");
    }

    public function delete($id)
    {
        $schoolClass = SchoolClass::find($id);
        $schoolClass->delete();
        return redirect()->route("class.index");
    }
}