@extends('layouts.app')

@section('content')

    <div class="p-4 shadow-sm card">

        <h2 class="mb-4">Add Student</h2>

        <form action="{{ route('students.store') }}" method="POST" novalidate enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Course</label>
                <select name="course_id" class="form-select @error('course_id') is-invalid @enderror" autofocus>
                    <option value="" @selected(!old('course_id'))>-</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>
                            {{ $course->code }} - {{ $course->name }}
                        </option>
                    @endforeach
                </select>
                @error('course_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">First Name</label>
                <input type="text"
                       name="first_name"
                       value="{{ old('first_name') }}"
                       class="form-control @error('first_name') is-invalid @enderror">

                @error('first_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Middle Name</label>
                <input type="text"
                       name="middle_name"
                       value="{{ old('middle_name') }}"
                       class="form-control @error('middle_name') is-invalid @enderror">

                @error('middle_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Last Name</label>
                <input type="text"
                       name="last_name"
                       value="{{ old('last_name') }}"
                       class="form-control @error('last_name') is-invalid @enderror">

                @error('last_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Gender</label>

                <select name="gender"
                        class="form-select @error('gender') is-invalid @enderror">

                    <option value="" @selected(!old('gender'))>-</option>

                    <option value="male" @selected(old('gender') == 'male')>
                        Male
                    </option>

                    <option value="female" @selected(old('gender') == 'female')>
                        Female
                    </option>

                </select>

                @error('gender')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- NEW STATUS FIELD --}}
            <div class="mb-3">
                <label class="form-label">Status</label>

                <select name="status"
                        class="form-select @error('status') is-invalid @enderror">

                    <option value="">- Select Status -</option>

                    <option value="active" @selected(old('status')=='active')>Active</option>
                    <option value="inactive" @selected(old('status')=='inactive')>Inactive</option>
                    <option value="suspended" @selected(old('status')=='suspended')>Suspended</option>
                    <option value="expelled" @selected(old('status')=='expelled')>Expelled</option>
                    <option value="graduated" @selected(old('status')=='graduated')>Graduated</option>
                    <option value="onleave" @selected(old('status')=='onleave')>On Leave</option>

                </select>

                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Date of Birth</label>

                <input type="date"
                       name="dob"
                       value="{{ old('dob') }}"
                       class="form-control @error('dob') is-invalid @enderror">

                @error('dob')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Address</label>

                <textarea name="address"
                          rows="3"
                          class="form-control @error('address') is-invalid @enderror">{{ old('address') }}</textarea>

                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Contact Number</label>

                <input type="text"
                       name="contact_number"
                       value="{{ old('contact_number') }}"
                       class="form-control @error('contact_number') is-invalid @enderror">

                @error('contact_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 form-check">

                <input class="form-check-input @error('scholarship_accredited') is-invalid @enderror"
                       type="checkbox"
                       name="scholarship_accredited"
                       value="1"
                       id="scholarship"
                       @checked(old('scholarship_accredited'))>

                <label class="form-check-label" for="scholarship">
                    Scholarship Accredited
                </label>

                @error('scholarship_accredited')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <div class="mb-3">

                <label class="form-label">Avatar</label>

                <input type="file"
                       name="avatar"
                       class="form-control @error('avatar') is-invalid @enderror">

                @error('avatar')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <button type="submit" class="btn btn-success">
                Save Student
            </button>

            <a href="{{ route('students.index') }}" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

@endsection