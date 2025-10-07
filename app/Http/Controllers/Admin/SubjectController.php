<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\SchoolClass;
use App\Models\Teacher;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::all();
        return view("admin.subject.index", compact("subjects"));
    }

    public function create()
    {
        $schoolClasses = SchoolClass::all();
        $teachers = Teacher::all();

        return view("admin.subject.create" , compact("schoolClasses","teachers"));
    }

    public function store(Request $request)
    {
        $subject = new Subject();

        $subject->name = $request->name;
        $subject->class_id = $request->class_id;
        $subject->teacher_id = $request->teacher_id;

        $subject->save();

        return redirect()->route("subject.index");
    }

    public function edit($id)
    {
        $subject = Subject::find($id);
        $schoolClass = SchoolClass::all();
        $teachers = Teacher::all();

        return view("admin.subject.edit", compact("subject" ,"schoolClass","teachers"));
    }

    public function update(Request $request, $id)
    {
        $subject = Subject::find($id);

        $subject->name = $request->name;
        $subject->class_id = $request->class_id;
        $subject->teacher_id = $request->teacher_id;

        $subject->save();

        return redirect()->route("subject.index");
    }

    public function delete($id)
    {
        $subject = Subject::find($id);
        $subject->delete();
        return redirect()->route("subject.index");
    }
}
