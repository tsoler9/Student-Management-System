@extends('layouts.app')
@section('title', 'Forgot Password')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-header bg-dark text-white text-center">
                <h4 class="mb-0">Forgot Password</h4>
            </div>
            <div class="card-body">
                @session('status')
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endsession

                <p class="text-muted text-center">
                    Enter your email and we'll send you a password reset link.
                </p>

                <form action="{{ route('password.email') }}" method="POST" novalidate>
                    @csrf

                   <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                            value="{{ old('email', request()->cookie('remembered_email')) }}"
                            class="form-control @error('email') is-invalid @enderror" autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button class="btn btn-primary w-100">Send Password Reset Link</button>
                </form>

                <div class="text-center mt-3">
                    <a href="{{ route('login') }}">Back to Login</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection