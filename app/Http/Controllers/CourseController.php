<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // Display a paginated list of courses
    public function index()
    {
        $courses = Course::with('teachers')->orderBy('id')->paginate(10)->withQueryString();
        return view('courses.index', compact('courses'));
    }

    // Show the form to create a new course
    public function create()
    {
        $teachers = User::where('role', 'teacher')->orderBy('name')->get();
        return view('courses.create', compact('teachers'));
    }

    // Store a newly created course
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:200',
            'code'        => 'required|string|max:20|unique:courses,code',
            'description' => 'nullable|string',
            'credits'     => 'required|integer|min:1|max:10',
            'teacher_ids' => 'nullable|array',
            'teacher_ids.*' => 'exists:users,id',
        ]);

        $teacherIds = $data['teacher_ids'] ?? [];
        unset($data['teacher_ids']);

        $course = Course::create($data);
        if (!empty($teacherIds)) {
            $course->teachers()->sync($teacherIds);
        }

        return redirect()->route('courses.index')->with('success', 'Course created.');
    }

    // Show the form to edit an existing course
    public function edit(Course $course)
    {
        $teachers = User::where('role', 'teacher')->orderBy('name')->get();
        $selectedTeachers = $course->teachers()->pluck('users.id')->toArray();
        return view('courses.edit', compact('course', 'teachers', 'selectedTeachers'));
    }

    // Update an existing course
    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:200',
            'code'        => 'required|string|max:20|unique:courses,code,' . $course->id,
            'description' => 'nullable|string',
            'credits'     => 'required|integer|min:1|max:10',
            'teacher_ids' => 'nullable|array',
            'teacher_ids.*' => 'exists:users,id',
        ]);

        $teacherIds = $data['teacher_ids'] ?? [];
        unset($data['teacher_ids']);

        $course->update($data);
        $course->teachers()->sync($teacherIds);

        return redirect()->route('courses.index')->with('success', 'Course updated.');
    }

    // Delete a course
    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course deleted.');
    }

    // Show the students enrolled in a course
    public function show(Course $course)
    {
        $students = $course->students; // assumes a many-to-many relationship
        $teachers = $course->teachers;
        return view('courses.show', compact('course', 'students', 'teachers'));
    }
}
