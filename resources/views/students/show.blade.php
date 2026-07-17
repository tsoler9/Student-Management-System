@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Student Details</h2>



    <div class="card">
        <div class="card-body">
            <p><strong>Course:</strong> {{ $student->course?->name ?? 'No course assigned' }}</p>
            <p><strong>First Name:</strong> {{ $student->first_name }}</p>
            <p><strong>Middle Name:</strong> {{ $student->middle_name }}</p>
            <p><strong>Last Name:</strong> {{ $student->last_name }}</p>
            <p><strong>Gender:</strong> {{ $student->gender }}</p>
            <p><strong>Date of Birth:</strong> {{ $student->dob }}</p>
            <p><strong>Address:</strong> {{ $student->address }}</p>
            <p><strong>Contact Number:</strong> {{ $student->contact_number }}</p>
            <p><strong>Scholarship:</strong>
                {{ $student->scholarship_accredited ? 'Yes' : 'No' }}
            </p>
            <a href="{{ route('students.index') }}">Back</a>
        </div>
    </div>
</div>
@endsection