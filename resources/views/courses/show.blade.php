@extends('layouts.app')

@section('content')

<div class="card shadow-sm p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="mb-0">Course Details</h2>

        <div class="d-flex gap-2">

            <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-warning btn-sm">
                Edit
            </a>

            <a href="{{ route('courses.index') }}" class="btn btn-secondary btn-sm">
                Back
            </a>

        </div>

    </div>

    <table class="table table-bordered w-auto">

        <tr>
            <th class="table-dark" style="width:200px;">ID</th>
            <td>{{ $course->id }}</td>
        </tr>

        <tr>
            <th class="table-dark">Course Code</th>
            <td>{{ $course->code }}</td>
        </tr>

        <tr>
            <th class="table-dark">Course Name</th>
            <td>{{ $course->name }}</td>
        </tr>

        <tr>
            <th class="table-dark">Enrolled Students</th>
            <td>{{ $course->students_count }}</td>
        </tr>

        <tr>
            <th class="table-dark">Created</th>
            <td>{{ $course->created_at->format('M d, Y') }}</td>
        </tr>

    </table>

</div>

@endsection