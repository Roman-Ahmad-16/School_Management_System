@extends('admin.dashboard.layouts.master')

@section('content')

    <div class="container mt-4">
        <h2 class="text-dark-mb-4">Add Student</h2>

        <form action="{{ route('student.update' , $student->id) }}" method="POST" enctype="multipartform-data"
            class="shadow p-4 rounded bg-light">
            @csrf

            <div class="row">
                <div class="mb-3 col-md-6">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $student->name) }}"
                        placeholder="Enter Class Name">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control"
                        value="{{ old('email', $student->email) }}" placeholder="Enter Email">
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="mb-3 col-md-6">
                    <label for="roll_number" class="form-label">Roll Number</label>
                    <input type="text" id="roll_number" name="roll_number" class="form-control"
                        value="{{ old('roll_number', $student->roll_number) }}" placeholder="Enter Class Name">
                    @error('roll_number')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="gender" class="form-label">Gender</label>
                    <select id="gender" name="gender" class="form-control">
                        <option value="">Select Gender</option>
                        <option value="Male" {{ old('gender', $student->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender', $student->gender) == 'Female' ? 'selected' : '' }}>Female
                        </option>
                        <option value="Other" {{ old('gender', $student->gender) == 'Other' ? 'selected' : '' }}>Other
                        </option>
                    </select>
                    @error('gender')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div class="mb-3">
                <label for="class_id" class="form-label">Assign Class</label>
                <select name="class_id" id="class_id" class="form-control">
                    <option value="">Select Class</option>
                    @foreach($schoolClasses as $Class)
                        <option value="{{ $Class->id }}" {{ old('class_id' , $schoolClasses->id) == $Class->id ? 'selected' : '' }}>
                            {{ $Class->name }}
                        </option>
                    @endforeach
                </select>
                @error('teacher_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button class="btn btn-success">update Student</button>
            <a href="{{ route('student.index') }}" calass="btn btn-secondary">Cancel</a>
        </form>
        
    </div>
@endsection