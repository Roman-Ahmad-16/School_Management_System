@extends('admin.dashboard.layouts.master')

@section('content')

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-senter mb-3">
            <h2>All Subjects</h2>
            <a href="{{ route('subject.create') }}" class="btn btn-dark btn-md">Add Subject</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Id</th>
                        <th>Subject Name</th>
                        <th>Class Name</th>
                        <th>Teacher Name</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($subjects as $subject)
                        <tr class="text-center">
                            <td>{{ $subject->id }}</td>
                            <td>{{ $subject->name }}</td>
                            <td>{{ $subject->class->name ?? '' }}</td>
                            <td>{{ $subject->teacher->name ?? '' }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('subject.edit', $subject->id) }}" class="btn btn-warning">Edit</a>
                                    <a href="{{ route('subject.delete', $subject->id) }}" class="btn btn-danger">Delete</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection