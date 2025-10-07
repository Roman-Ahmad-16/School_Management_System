@extends('admin.dashboard.layouts.master')

@section('content')

    <div class="container mt-4">
        <h2 class="text-dark-mb-4">Add Subject</h2>

        <form action="{{ route('subject.store') }}" method="POST" enctype="multipartform-data"
            class="shadow p-4 rounded bg-light">
            @csrf

            <div class="row">
                <div class="mb-3 >
                        <label for=" name" class="form-label">Subject Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}"
                        placeholder="Enter Class Name">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="row">

                <div class="mb-3 col-md-6">
                    <label for="class_id" class="form-label">Assign Class</label>
                    <select name="class_id" id="class_id" class="form-control">
                        <option value="">Select Class</option>
                        @foreach($schoolClasses as $Class)
                            <option value="{{ $Class->id }}" {{ old('class_id') == $Class->id ? 'selected' : '' }}>
                                {{ $Class->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('class_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="teacher_id" class="form-label">Assign Teacher</label>
                    <select name="teacher_id" id="teacher_id" class="form-control">
                        <option value="">Select Teacher</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('teacher_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <button class="btn btn-success">Save Student</button>
            <a href="{{ route('student.index') }}" calass="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection