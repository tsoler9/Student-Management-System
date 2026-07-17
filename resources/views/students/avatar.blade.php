@extends('layouts.app')

@section('content')

<div class="card shadow-sm p-4">

    <h2 class="mb-4">Update Student Avatar</h2>

    <div class="mb-4">

        @if($student->avatar)

            <img src="{{ $student->avatar_url }}"
                 width="150"
                 height="150"
                 style="object-fit:cover;border-radius:50%;">

        @else

            <p>No avatar uploaded.</p>

        @endif

    </div>

    <form action="{{ route('students.avatar.update', $student) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">

            <label class="form-label">Select New Avatar</label>

            <input type="file"
                   name="avatar"
                   class="form-control @error('avatar') is-invalid @enderror">

            @error('avatar')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <button type="submit" class="btn btn-primary">
            Update Avatar
        </button>

        <a href="{{ route('students.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection
