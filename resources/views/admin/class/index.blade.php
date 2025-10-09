@extends('admin.dashboard.layouts.master')

@section('content')

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>All Classes</h2>
        <a href="{{ route('class.create') }}" class="btn btn-dark">Add Teacher</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>Id</th>
                    <th>Class Name</th>
                    <th>Teacher</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($schoolClasses as $class)
                    <tr class="text-center">
                        <td>{{ $class->id }}</td>
                        <td>{{ $class->name }}</td>
                        <td>{{ $class->teacher->name ?? 'No Teacher'}}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('class.edit' , $class->id) }}" class="btn btn-warning">Edit</a>
                                <a href="{{ route('class.delete' , $class->id) }}" class="btn btn-danger">Delete</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
