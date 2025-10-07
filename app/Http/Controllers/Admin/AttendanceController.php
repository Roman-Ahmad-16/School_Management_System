<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Student;


class AttendanceController extends Controller
{
    public function index() 
    {
        $attendences = Attendance::all();   
        return view("admin.attendence.index", compact("attendences"));
    }

    public function create()    
    {
        $students = Student::all();
        return view("admin.attendence.create" , compact('students'));
    }

    public function store(Request $request) 
    {
        $attendence = new Attendance();

        $attendence -> date = $request->date;
        $attendence -> status = $request->status;
        $attendence -> student_id = $request->student_id;

        $attendence->save();

        return redirect()->route("attendence.index");
    }

    public function edit($id)
    {
        $attendence = Attendance::find($id);
        $students = Student::all();
        return view("admin.attendence.edit", compact("attendence" , compact('students')));
    }

    public function update(Request $request, $id)
    {
        $attendence = Attendance::find($id);

        $attendence -> date = $request->date;
        $attendence -> status = $request->status;
        $attendence -> student_id = $request->student_id;

        $attendence->save();

        return redirect()->route("attendence.index");
    }

    public function delete($id)
    {
        $attendence = Attendance::find($id);
        $attendence->delete();
        return redirect()->route("attendence.index");
    }
}
