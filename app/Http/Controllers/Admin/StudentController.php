<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\SchoolClass;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view("admin.student.index", compact("students"));
    }

    public function create()
    {
        $schoolClasses = SchoolClass::all();
        return view("admin.student.create", compact('schoolClasses'));
    }

    public function store(Request $request)
    {
        $student = new Student();

        $student->name = $request->name;
        $student->email = $request->email;
        $student->gender = $request->gender;
        $student->roll_number = $request->roll_number;
        $student->class_id = $request->class_id;

        $student->save();

        return redirect()->route("student.index");
    }

    public function edit($id)
    {
        $student = Student::find($id);
        $schoolClasses = SchoolClass::all();
        return view("admin.student.edit", compact("student", 'schoolClasses'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        $student->name = $request->name;
        $student->email = $request->email;
        $student->gender = $request->gender;
        $student->roll_number = $request->roll_number;
        $student->class_id = $request->class_id;

        $student->save();

        return redirect()->route("student.index");
    }

    public function delete($id)
    {
        $student = Student::find($id);
        $student->delete();
        return redirect()->route("student.index");
    }

    public function detail($id)
    {
        $student = Student::with([
            'class.teacher',
            'class.exams.subject'
            
        ])->find($id);
        return view('admin.student.show', compact('student'));
    }
}
