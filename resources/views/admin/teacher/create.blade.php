@extends('admin.dashboard.layouts.master')

@section('content')

<div class="container mt-4">
    <h2 class="text-dark mb-4">Add New Teacher</h2>

    <form action="{{ route('teacher.store') }}" method="POST" enctype="multipart/form-data"
        class="shadow p-4 rounded bg-light">
        @csrf

        <div class="row">
            <div class="mb-3 col-md-6">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Enter your name">
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3 col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="Email must be unique">
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Enter your phone number">
                @error('phone')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="qualification" class="form-label">Qualification</label>
                <input type="text" class="form-control" id="qualification" name="qualification" value="{{ old('qualification') }}" placeholder="Enter Your Qualification">
                @error('qualification')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <button class="btn btn-success">Save Teacher</button>
        <a href="{{ route('teacher.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
