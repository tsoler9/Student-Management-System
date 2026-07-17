@extends('layouts.app')

@section('content')

<div class="card shadow-sm p-4">

    <h2 class="mb-4">Add Course</h2>

    <form action="{{ route('courses.store') }}" method="POST">

        @csrf

        <div class="mb-3">

            <label class="form-label">Course Code</label>

            <input type="text"
                   name="code"
                   value="{{ old('code') }}"
                   class="form-control @error('code') is-invalid @enderror">

            @error('code')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

        <div class="mb-3">

            <label class="form-label">Course Name</label>

            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror">

            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

        <button class="btn btn-primary">
            Save Course
        </button>

        <a href="{{ route('courses.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection
