@extends('admin.dashboard.layouts.master')

@section('content')

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-senter mb-3">
            <h2>All Marks</h2>
            <a href="{{ route('mark.create') }}" class="btn btn-dark btn-md">Add Marks</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Id</th>
                        <th>Marks Obtained</th>
                        <th>Exam Name</th>
                        <th>Student Name</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($marks as $mark)
                        <tr class="text-center">
                            <td>{{ $mark->id }}</td>
                            <td>{{ $mark->marks_obtained }}</td>
                            <td>{{ $mark->exam->title ?? '' }}</td>
                            <td>{{ $mark->student->name ?? '' }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('mark.edit', $mark->id) }}" class="btn btn-warning">Edit</a>
                                    <a href="{{ route('mark.delete', $mark->id) }}" class="btn btn-danger">Delete</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection