@extends('admin.dashboard.layouts.master')

@section('content')

<div class="container mt-4">
    <h2 class="text-dark mb-4">Edit Attendance</h2>

    <form action="{{ route('attendence.update', $attendence->id) }}" method="POST" enctype="multipart/form-data"
          class="shadow p-4 rounded bg-light">
        @csrf

        <div class="row">
            {{-- Date Field --}}
            <div class="mb-3 col-md-6">
                <label for="date" class="form-label">Attendance Date</label>
                <input type="date" id="date" name="date" class="form-control"
                       value="{{ old('date', $attendence->date) }}" placeholder="Select Attendance Date">
                @error('date')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Status Field --}}
            <div class="mb-3 col-md-6">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="">Select Status</option>
                    <option value="Present" {{ old('status', $attendence->status) == 'Present' ? 'selected' : '' }}>Present</option>
                    <option value="Absent" {{ old('status', $attendence->status) == 'Absent' ? 'selected' : '' }}>Absent</option>
                    <option value="Leave" {{ old('status', $attendence->status) == 'Leave' ? 'selected' : '' }}>Leave</option>
                </select>
                @error('status')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Student Field --}}
            <div class="mb-3 col-md-6">
                <label for="student_id" class="form-label">Select Student</label>
                <select name="student_id" id="student_id" class="form-control">
                    <option value="">Select Student</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" {{ old('student_id', $attendence->student_id) == $student->id ? 'selected' : '' }}>
                            {{ $student->name }}
                        </option>
                    @endforeach
                </select>
                @error('student_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <button class="btn btn-success">Update Attendance</button>
        <a href="{{ route('attendence.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
