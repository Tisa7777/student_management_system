<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\TeachingSchedule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class StudentPortalController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $student = Student::where('email', $user->email)->first();

        if (!$student) {
            return view('student.dashboard', [
                'student' => null,
                'courses' => collect(),
                'availableCourses' => collect(),
            ]);
        }

        $courses = $student->courses()->orderBy('title')->get();
        $availableCourses = Course::whereNotIn('id', $courses->pluck('id'))
            ->orderBy('title')
            ->get();

        return view('student.dashboard', [
            'student' => $student,
            'courses' => $courses,
            'availableCourses' => $availableCourses,
        ]);
    }

    public function courses()
    {
        $user = Auth::user();

        $student = Student::where('email', $user->email)->first();

        if (!$student) {
            return view('student.courses', [
                'student' => null,
                'courses' => collect(),
                'schedules' => collect(),
            ]);
        }

        $student->load(['courses.teachers']);

        $courseIds = $student->courses->pluck('id')->all();
        $schedules = TeachingSchedule::with(['course', 'teacher'])
            ->whereIn('course_id', $courseIds)
            ->orderBy('day_of_week')
            ->orderBy('starts_at')
            ->get();

        return view('student.courses', [
            'student' => $student,
            'courses' => $student->courses,
            'schedules' => $schedules,
        ]);
    }

    public function enroll(Request $request)
    {
        $user = Auth::user();
        $student = Student::where('email', $user->email)->first();

        if (!$student) {
            return back()->withErrors(['course_id' => 'Student profile not found. Contact admin.']);
        }

        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
        ]);

        $exists = Enrollment::where('student_id', $student->id)
            ->where('course_id', $validated['course_id'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['course_id' => 'You are already enrolled in this course.']);
        }

        Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $validated['course_id'],
            'enrolled_at' => now(),
        ]);

        return redirect()->route('student.dashboard')->with('success', 'Enrolled successfully.');
    }
}
