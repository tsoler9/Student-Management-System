<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveCourseRequest;
use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::paginate(5);

        return view('courses.index', compact('courses'));
    }

    public function show(Course $course)
    {
        $course->loadCount('students');

        return view('courses.show', compact('course'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(SaveCourseRequest $request, Course $course)
    {
        $course->update($request->validated());

        return redirect()->route('courses.index');
    }

    public function destroy(Course $course) //return back helper not redirect
    {
        if ($course->students()->exists()) {
            return back()
                ->with('error', 'This course cannot be deleted because it still has students enrolled in it.');
        }

        $course->delete();

        return redirect()->route('courses.index');
    }

    public function store(SaveCourseRequest $request) //return to_route helper not redirect()-> route
    {
        Course::create($request->validated());

        return to_route('courses.index');
    }
}
