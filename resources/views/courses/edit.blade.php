@extends('layouts.app')

@section('content')

<div class="card shadow-sm p-4">

    <h2 class="mb-4">Edit Course</h2>

    <form action="{{ route('courses.update', $course->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">

            <label class="form-label">Course Code</label>

            <input type="text"
                   name="code"
                   value="{{ old('code', $course->code) }}"
                   class="form-control @error('code') is-invalid @enderror">

            @error('code')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

        <div class="mb-3">

            <label class="form-label">Course Name</label>

            <input type="text"
                   name="name"
                   value="{{ old('name', $course->name) }}"
                   class="form-control @error('name') is-invalid @enderror">

            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

        <button type="submit" class="btn btn-success">
            Update Course
        </button>

        <a href="{{ route('courses.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection