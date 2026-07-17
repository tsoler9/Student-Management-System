@extends('layouts.app')

@section('content')

<div class="card shadow-sm p-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h2 class="mb-0">Course List</h2>

        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            Add Course
        </a>

    </div>

    <div class="table-responsive">

        <table class="table table-bordered table-hover table-striped align-middle">

            <thead class="table-dark">

                <tr>
                    <th>ID</th>
                    <th>Course Code</th>
                    <th>Course Name</th>
                    <th width="170">Action</th>
                </tr>

            </thead>

            <tbody>

                @forelse($courses as $course)

                    <tr>

                        <td>{{ $course->id }}</td>

                        <td>{{ $course->code }}</td>

                        <td>{{ $course->name }}</td>

                        <td>

                            <a href="{{ route('courses.show', $course->id) }}"
                               class="btn btn-info btn-sm">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('courses.destroy', $course->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete this course?')">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4" class="text-center">
                            No courses found.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="d-flex justify-content-center mt-3">

        {{ $courses->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection
