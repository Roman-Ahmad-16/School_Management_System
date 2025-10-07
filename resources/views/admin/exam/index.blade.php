@extends('admin.dashboard.layouts.master')

@section('content')

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-senter mb-3">
            <h2>All Exams</h2>
            <a href="{{ route('exam.create') }}" class="btn btn-dark btn-md">Add Exam</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Id</th>
                        <th>Exam Name</th>
                        <th>Class Name</th>
                        <th>Subject Name</th>
                        <th>Exam Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($exams as $exam)
                        <tr class="text-center">
                            <td>{{ $exam->id }}</td>
                            <td>{{ $exam->title }}</td>
                            <td>{{ $exam->class->name ?? '' }}</td>
                            <td>{{ $exam->subject->name ?? '' }}</td>
                            <td>{{ $exam->exam_date }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('exam.edit', $exam->id) }}" class="btn btn-warning">Edit</a>
                                    <a href="{{ route('exam.delete', $exam->id) }}" class="btn btn-danger">Delete</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection