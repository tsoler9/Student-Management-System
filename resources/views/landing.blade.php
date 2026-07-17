@extends('layouts.app')

@section('content')
    <div class="container py-5">

        <div class="hero">

            <div class="mb-4 d-flex justify-content-center align-items-center gap-4">

                <img src="{{ asset('images/pmti.jpeg') }}" alt="PMTI LOGO" width="90" class="hero-logo">

                <img src="{{ asset('images/digipep.png') }}" alt="DIGIPEP LOGO" width="90" class="hero-logo">

                <img src="{{ asset('images/ccs.jpeg') }}" alt="GCCCS LOGO" width="90" class="hero-logo">

            </div>

            <span class="hero-eyebrow">
                Gordon College CCS BSIT
            </span>

            <h1>Student Management System</h1>

            <p>
                The Student Management System is a web-based application designed
                to simplify the management of student records and course information.
                It enables administrators to efficiently organize student profiles,
                monitor course assignments, and perform CRUD operations in a secure
                and user-friendly environment.
            </p>

            <div class="buttons">
                <a href="{{ route('login') }}" class="btn btn-hero-primary">
                    Login
                </a>

                <a href="{{ route('register') }}" class="btn btn-hero-secondary">
                    Register
                </a>
            </div>

            <div class="hero-stats mt-5">

                <div class="stat-card">
                    <h2>500+</h2>
                    <span>Students</span>
                </div>

                <div class="stat-card">
                    <h2>23+</h2>
                    <span>Courses</span>
                </div>

                <div class="stat-card">
                    <h2>100%</h2>
                    <span>Secure Records</span>
                </div>

            </div>
        </div>

        <div class="feature-grid">

            <div class="feature-card feature-card-teal">
                <h3>Student Records</h3>
                <p>
                    Manage student information including personal details,
                    contact information, status, and course assignments.
                </p>
            </div>

            <div class="feature-card feature-card-blue">
                <h3>Course Management</h3>
                <p>
                    Organize available courses and easily associate students
                    with their enrolled programs.
                </p>
            </div>

            <div class="feature-card feature-card-cyan">
                <h3>Secure Authentication</h3>
                <p>
                    Access the system through Laravel Authentication with
                    Login, Registration, Remember Me, and Password Reset.
                </p>
            </div>

        </div>

    </div>
@endsection
