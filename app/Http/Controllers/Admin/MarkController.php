<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mark;
use App\Models\Student;
use App\Models\Exam;


class MarkController extends Controller
{
    public function index()
    {
        $marks = Mark::all();
        return view("admin.mark.index", compact("marks"));
    }

    public function create()
    {
        $students = Student::all();
        $exams = Exam::all();

        return view("admin.mark.create", compact("students", "exams"));
    }

    public function store(Request $request)
    {
        $mark = new Mark();

        $mark->marks_obtained = $request->marks_obtained;
        $mark->exam_id = $request->exam_id;
        $mark->student_id = $request->student_id;

        $mark->save();

        return redirect()->route("mark.index");
    }

    public function edit($id)
    {
        $mark = Mark::find($id);
        $students = Student::all();
        $exams = Exam::all();

        return view("admin.mark.edit", compact("mark" ,"students","exams"));
    }

    public function update(Request $request, $id)
    {
        $mark = Mark::find($id);

        $mark->marks_obtained = $request->marks_obtained;
        $mark->exam_id = $request->exam_id;
        $mark->student_id = $request->student_id;

        $mark->save();

        return redirect()->route("mark.index");
    }

    public function delete($id)
    {
        $mark = Mark::find($id);
        $mark->delete();
        return redirect()->route("mark.index");
    }
}
