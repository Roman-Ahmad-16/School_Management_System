@extends('admin.dashboard.layouts.master')

@section('content')

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-senter mb-3">
            <h2>All Teachers</h2>
            <a href="{{ route('teacher.create') }}" class="btn btn-dark btn-md">Add Teacher</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Qualification</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($teachers as $teacher)
                        <tr class="text-center">
                            <td>{{ $teacher->id }}</td>
                            <td>{{ $teacher->name }}</td>
                            <td>{{ $teacher->email }}</td>
                            <td>{{ $teacher->phone }}</td>
                            <td>{{ $teacher->qualification }}</td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('teacher.edit', $teacher->id) }}" class="btn btn-warning">Edit</a>
                                    <a href="{{ route('teacher.delete', $teacher->id) }}" class="btn btn-danger">Delete</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection