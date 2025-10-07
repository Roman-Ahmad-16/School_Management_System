@extends('admin.dashboard.layouts.master')

@section('content')

    <div class="container mt-4">
        <h2 class="text-dark-mb-4">Add Class</h2>

        <form action="{{ route('class.update', $schoolClass->id) }}" method="POST" enctype="multipartform-data"
            class="shadow p-4 rounded bg-light">
            @csrf

            <div class="row">
                <div class="mb-3 col-md-6">
                    <label for="name" class="form-label">Class Name</label>
                    <input type="text" id="name" name="name" class="form-control"
                        value="{{ old('name', $schoolClass->name) }}" placeholder="Enter Class Name">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="teacher_id" class="form-label">Assign Teacher</label>
                    <select name="teacher_id" id="teacher_id" class="form-control">
                        <option value="">Select Teacher</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}" {{ old('teacher_id', $schoolClass->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('teacher_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <button class="btn btn-success">Update Class</button>
            <a href="{{ route('class.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection