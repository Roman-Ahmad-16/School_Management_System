@extends('admin.dashboard.layouts.master')

@section('content')

    <div class="container mt-4">
        <h2 class="text-dark-mb-4">Edit Exam</h2>

        <form action="{{ route('exam.update', $exam->id) }}" method="POST" enctype="multipartform-data"
            class="shadow p-4 rounded bg-light">
            @csrf

            <div class="row">
                <div class="mb-3 col-md-6">
                    <label for="title" class="form-label">Name</label>
                    <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $exam->title) }}"
                        placeholder="Enter Class Name">
                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="exam_date" class="form-label">Exam Date</label>
                    <input type="date" id="exam_date" name="exam_date" class="form-control"
                        value="{{ old('exam_date', $exam->exam_date) }}" placeholder="Enter Exam Name">
                    @error('exam_date')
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
                            <option value="{{ $Class->id }}" {{ old('class_id' , $exam->class_id) == $Class->id ? 'selected' : '' }}>
                                {{ $Class->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('class_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="subject_id" class="form-label">Select Subject</label>
                    <select name="subject_id" id="subject_id" class="form-control">
                        <option value="">Select Subject</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ old('subject_id' , $exam->subject_id) == $subject->id ? 'selected' : '' }}>
                                {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('subject_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <button class="btn btn-success">Update Exam</button>
            <a href="{{ route('exam.index') }}" calass="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection