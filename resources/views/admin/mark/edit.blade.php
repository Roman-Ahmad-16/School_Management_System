@extends('admin.dashboard.layouts.master')

@section('content')

    <div class="container mt-4">
        <h2 class="text-dark-mb-4">Edit Mark</h2>

        <form action="{{ route('mark.update', $mark->id) }}" method="POST" enctype="multipartform-data"
            class="shadow p-4 rounded bg-light">
            @csrf


            <div class="row">
                <div class="mb-3">
                    <label for="marks_obtained" class="form-label">Marks Obtained</label>
                    <input type="text" id="marks_obtained" name="marks_obtained" class="form-control" value="{{ old('marks_obtained' , $mark->marks_obtained) }}"
                        placeholder="Enter Obtained Marks">
                    @error('marks_obtained')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div class="row">
                <div class="mb-3 col-md-6">
                    <label for="exam_id" class="form-label">Assign Exam</label>
                    <select name="exam_id" id="exam_id" class="form-control">
                        <option value="">Select Exam</option>
                        @foreach($exams as $exam)
                            <option value="{{ $exam->id }}" {{ old('exam_id' , $mark->exam_id) == $exam->id ? 'selected' : '' }}>
                                {{ $exam->title }}
                            </option>
                        @endforeach
                    </select>
                    @error('exam_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="student_id" class="form-label">Select Student</label>
                    <select name="student_id" id="student_id" class="form-control">
                        <option value="">Select Student</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ old('student_id' , $mark->student_id) == $student->id ? 'selected' : '' }}>
                                {{ $student->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('student_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <button class="btn btn-success">Update Mark</button>
            <a href="{{ route('mark.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection