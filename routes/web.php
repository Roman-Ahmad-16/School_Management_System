<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\MarkController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});






Route::get('/arrays', function () {
    return view('arrays.array');
});

Route::get('/array', function () {
    return view('arrays.associative_array');
});
Route::get('/array_m', function () {
    return view('arrays.multidimensional_array');
});















Route::get('/dashboard', function () {
    return view('admin.dashboard.layouts.master');
});

//////////// Teacher ////////////
Route::get('/teachers', [TeacherController::class, 'index'])->name('teacher.index');
Route::get('/teacher/create', [TeacherController::class, 'create'])->name('teacher.create');
Route::post('/teacher/store', [TeacherController::class, 'store'])->name('teacher.store');
Route::get('/teachers/edit/{id}', [TeacherController::class, 'edit'])->name('teacher.edit');
Route::post('/teacher/update/{id}', [TeacherController::class, 'update'])->name('teacher.update');
Route::get('/teacher/delete/{id}', [TeacherController::class, 'delete'])->name('teacher.delete');


//////////// SchoolClass ////////////
Route::get('/class', [SchoolClassController::class, 'index'])->name('class.index');
Route::get('/class/create', [SchoolClassController::class, 'create'])->name('class.create');
Route::post('/class/store', [SchoolClassController::class, 'store'])->name('class.store');
Route::get('/class/edit/{id}', [SchoolClassController::class, 'edit'])->name('class.edit');
Route::post('/class/update/{id}', [SchoolClassController::class, 'update'])->name('class.update');
Route::get('/class/delete/{id}', [SchoolClassController::class, 'delete'])->name('class.delete');


//////////// Student ////////////
Route::get('/student', [StudentController::class, 'index'])->name('student.index');
Route::get('/student/create', [StudentController::class, 'create'])->name('student.create');
Route::post('/student/store', [StudentController::class, 'store'])->name('student.store');
Route::get('/student/edit/{id}', [StudentController::class, 'edit'])->name('student.edit');
Route::post('/student/update/{id}', [StudentController::class, 'update'])->name('student.update');
Route::get('/student/delete/{id}', [StudentController::class, 'delete'])->name('student.delete');
Route::get('/student/detail/{id}', [StudentController::class, 'detail'])->name('student.detail');


//////////// Subject ////////////
Route::get('/subject', [SubjectController::class, 'index'])->name('subject.index');
Route::get('/subject/create', [SubjectController::class, 'create'])->name('subject.create');
Route::post('/subject/store', [SubjectController::class, 'store'])->name('subject.store');
Route::get('/subject/edit/{id}', [SubjectController::class, 'edit'])->name('subject.edit');
Route::post('/subject/update/{id}', [SubjectController::class, 'update'])->name('subject.update');
Route::get('/subject/delete/{id}', [SubjectController::class, 'delete'])->name('subject.delete');


//////////// Exam ////////////
Route::get('/exam', [ExamController::class, 'index'])->name('exam.index');
Route::get('/exam/create', [ExamController::class, 'create'])->name('exam.create');
Route::post('/exam/store', [ExamController::class, 'store'])->name('exam.store');
Route::get('/exam/edit/{id}', [ExamController::class, 'edit'])->name('exam.edit');
Route::post('/exam/update/{id}', [ExamController::class, 'update'])->name('exam.update');
Route::get('/exam/delete/{id}', [ExamController::class, 'delete'])->name('exam.delete');


//////////// Mark ////////////
Route::get('/mark', [MarkController::class, 'index'])->name('mark.index');
Route::get('/mark/create', [MarkController::class, 'create'])->name('mark.create');
Route::post('/mark/store', [MarkController::class, 'store'])->name('mark.store');
Route::get('/mark/edit/{id}', [MarkController::class, 'edit'])->name('mark.edit');
Route::post('/mark/update/{id}', [MarkController::class, 'update'])->name('mark.update');
Route::get('/mark/delete/{id}', [MarkController::class, 'delete'])->name('mark.delete');


//////////// Attendence ////////////
Route::get('/attendence', [AttendanceController::class, 'index'])->name('attendence.index');
Route::get('/attendence/create', [AttendanceController::class, 'create'])->name('attendence.create');
Route::post('/attendence/store', [AttendanceController::class, 'store'])->name('attendence.store');
Route::get('/attendence/edit/{id}', [AttendanceController::class, 'edit'])->name('attendence.edit');
Route::post('/attendence/update/{id}', [AttendanceController::class, 'update'])->name('attendence.update');
Route::get('/attendence/delete/{id}', [AttendanceController::class, 'delete'])->name('attendence.delete');