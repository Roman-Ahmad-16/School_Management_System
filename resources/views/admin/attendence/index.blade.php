@extends('admin.dashboard.layouts.master')

@section('content')

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-senter mb-3">
            <h2>All Attendees</h2>
            <a href="{{ route('attendence.create') }}" class="btn btn-dark btn-md">Add Attendence</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Id</th>
                        <th>Student Name</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($attendences as $attendence)
                        <tr class="text-center">
                            <td>{{ $attendence->id }}</td>
                            <td>{{ $attendence->student->name ?? '' }}</td>
                            <td>{{ $attendence->date }}</td>
                            <td>{{ $attendence->status }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('attendence.edit', $attendence->id) }}" class="btn btn-warning">Edit</a>
                                    <a href="{{ route('attendence.delete', $attendence->id) }}" class="btn btn-danger">Delete</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection