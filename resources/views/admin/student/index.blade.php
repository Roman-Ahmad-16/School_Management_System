@extends('admin.dashboard.layouts.master')

@section('content')

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-senter mb-3">
            <h2>All Students</h2>
            <a href="{{ route('student.create') }}" class="btn btn-dark btn-md">Add Student</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Id</th>
                        <th>Class Name</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Roll Number</th>
                        <th>Gender</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($students as $student)
                        <tr class="text-center">
                            <td>{{ $student->id }}</td>
                            <td>{{ $student->class->name ?? '' }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->roll_number }}</td>
                            <td>{{ $student->gender }}</td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('student.edit', $student->id) }}" class="btn btn-warning">Edit</a>
                                    <a href="{{ route('student.detail', $student->id) }}" class="btn btn-primary">Detail</a>
                                    <a href="{{ route('student.delete', $student->id) }}" class="btn btn-danger">Delete</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection