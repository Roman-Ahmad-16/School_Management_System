<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\Subject;
use App\Models\SchoolClass;

class ExamController extends Controller
{
    public function index() 
    {
        $exams = Exam::all();
        return view("admin.exam.index", compact("exams"));
    }

    public function create()    
    {
        $schoolClasses = SchoolClass::all();
        $subjects = Subject::all();
        return view("admin.exam.create" , compact("schoolClasses","subjects"));
    }

    public function store(Request $request)
    {
        $exam = new Exam();

        $exam->title = $request->title;
        $exam->exam_date = $request->exam_date;
        $exam->class_id = $request->class_id;
        $exam->subject_id = $request->subject_id;

        $exam->save();

        return redirect()->route("exam.index");
    }

    public function edit($id)
    {
        $exam = Exam::find($id);
        $schoolClasses = SchoolClass::all();
        $subjects = Subject::all();

        return view("admin.exam.edit" , compact('exam',"schoolClasses","subjects"));    }

    public function update(Request $request, $id)
    {
        $exam = Exam::find($id);

        $exam->title = $request->title;
        $exam->exam_date = $request->exam_date;
        $exam->class_id = $request->class_id;
        $exam->subject_id = $request->subject_id;

        $exam->save();

        return redirect()->route("exam.index");
    }

    public function delete($id)
    {
        $exam = Exam::find($id);
        $exam->delete();
        return redirect()->route("exam.index");
    }
}
