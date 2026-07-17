<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\SaveStudentRequest;
use App\Http\Requests\UpdateAvatarRequest;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['course', 'creator'])
            ->filter(request('filter'))
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('students.index', [
            'students' => $students,
            'users' => User::orderBy('name')->get(),
        ]);
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function create()
    {
        $courses = Course::all();

        return view('students.create', compact('courses'));
    }

    public function edit(Student $student)
    {
        abort_unless($student->can_modify, 403);

        $courses = Course::all();

        return view('students.edit', compact('student', 'courses'));
    }
    public function store(SaveStudentRequest $request)
    {
        $data = $request->validated();

        if (isset($data['avatar'])) {
            $data['avatar'] = $data['avatar']->store('avatars', 'public');
        }

        auth()->user()->students()->create($data);

        return to_route('students.index');
    }

    public function update(SaveStudentRequest $request, Student $student)
    {
        abort_unless($student->can_modify, 403);

        $data = $request->validated();

        unset($data['avatar']);

        $student->update($data);

        return to_route('students.index');
    }

    public function editAvatar(Student $student)
    {
        abort_unless($student->can_modify, 403);

        return view('students.avatar', compact('student'));
    }

    public function updateAvatar(UpdateAvatarRequest $request, Student $student)
    {
        abort_unless($student->can_modify, 403);

        if ($student->avatar) {
            Storage::disk('public')->delete($student->avatar);
        }

        $student->update([
            'avatar' => $request->file('avatar')->store('avatars', 'public'),
        ]);

        return to_route('students.index');
    }

    public function destroy(Student $student)
    {
        abort_unless($student->can_modify, 403);
        
        if ($student->avatar) {
            Storage::disk('public')->delete($student->avatar);
        }

        $student->delete();

        return to_route('students.index');
    }
}


