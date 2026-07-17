@extends('layouts.app')

@section('content')

    <div class="card shadow-sm p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h2 class="mb-0">Student List</h2>

            <a href="{{ route('students.create') }}" class="btn btn-primary">
                Add Student
            </a>

        </div>

        {{-- FILTERS --}}
        <form method="GET" class="row g-3 mb-3">

            <div class="col-md-3">
                <label class="form-label">Status</label>

                <select name="filter[status]" class="form-select">

                    <option value="" @selected(!request('filter.status'))>All</option>

                    <option value="active" @selected(request('filter.status') == 'active')>Active</option>
                    <option value="inactive" @selected(request('filter.status') == 'inactive')>Inactive</option>
                    <option value="suspended" @selected(request('filter.status') == 'suspended')>Suspended</option>
                    <option value="expelled" @selected(request('filter.status') == 'expelled')>Expelled</option>
                    <option value="graduated" @selected(request('filter.status') == 'graduated')>Graduated</option>
                    <option value="onleave" @selected(request('filter.status') == 'onleave')>On Leave</option>

                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Creator</label>

                <select name="filter[created_by]" class="form-select">

                    <option value="" @selected(!request('filter.created_by'))>All</option>

                    @foreach($users as $user)

                        <option value="{{ $user->id }}" @selected(request('filter.created_by') == $user->id)>

                            {{ $user->name }}

                        </option>

                    @endforeach

                </select>
            </div>

            <div class="col-md-3 align-self-end">

                <button class="btn btn-primary">
                    Filter
                </button>

                <a href="{{ route('students.index') }}" class="btn btn-secondary">
                    Reset
                </a>

            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-bordered table-hover table-striped align-middle">

                <thead class="table-dark">

                    <tr>

                        <th>ID</th>
                        <th>Avatar</th>
                        <th>Course</th>
                        <th>First Name</th>
                        <th>Middle Name</th>
                        <th>Last Name</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th>Gender</th>
                        <th>Date of Birth</th>
                        <th>Address</th>
                        <th>Contact Number</th>
                        <th>Scholarship</th>
                        <th width="225">Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($students as $student)

                        <tr>

                            <td>{{ $student->id }}</td>

                            <td>
                                @if($student->avatar_url)
                                    <img src="{{ $student->avatar_url }}" width="60" height="60"
                                        style="object-fit:cover;border-radius:50%;">
                                @else
                                    No Image
                                @endif
                            </td>

                            <td>{{ optional($student->course)->code }}</td>

                            <td>{{ $student->first_name }}</td>

                            <td>{{ $student->middle_name }}</td>

                            <td>{{ $student->last_name }}</td>

                            <td>
                                <span class="badge badge-status-{{ $student->status }}">
                                    {{ ucfirst($student->status) }}
                                </span>
                            </td>

                            <td>{{ $student->creator?->name }}</td>

                            <td>{{ $student->gender }}</td>

                            <td>{{ $student->dob }}</td>

                            <td>{{ $student->address }}</td>

                            <td>{{ $student->contact_number }}</td>

                            <td>
                                @if($student->scholarship_accredited)
                                    <span class="badge bg-success">Yes</span>
                                @else
                                    <span class="badge bg-secondary">No</span>
                                @endif
                            </td>

                            <td>

                                <div class="d-flex flex-column gap-1">

                                    {{-- First Row --}}
                                    <div class="d-flex gap-1">

                                        <a href="{{ route('students.show', $student) }}" class="btn btn-info btn-sm">
                                            View Details
                                        </a>

                                        @if($student->can_modify)
                                            <a href="{{ route('students.edit', $student) }}" class="btn btn-warning btn-sm">
                                                Edit
                                            </a>
                                        @endif

                                    </div>

                                    {{-- Second Row --}}
                                    @if($student->can_modify)

                                        <div class="d-flex gap-1">

                                            <a href="{{ route('students.avatar', $student) }}" class="btn btn-secondary btn-sm">
                                                Update Avatar
                                            </a>

                                            <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm w-100"
                                                    onclick="return confirm('Delete this student?')">
                                                    Delete
                                                </button>

                                            </form>

                                        </div>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="14" class="text-center">
                                No students found.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">

            {{ $students->links('pagination::bootstrap-5') }}

        </div>

    </div>

@endsection
