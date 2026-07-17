@extends('layouts.app')

@section('content')

    <div class="hero">

        <h1>Student Information System</h1>

        <p>
            Welcome to the Student Information System. :)
        </p>

        <div class="buttons">
            <a href="{{ route('students.index') }}" class="btn">Students</a>

            <a href="{{ route('courses.index') }}" class="btn">Courses</a>
        </div>
    </div>

@endsection