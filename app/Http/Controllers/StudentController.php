<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    /**
     * Display a listing of the students.
     */
    public function index()
    {
        $students = Student::orderBy('id')->paginate(10);

        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created student in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'max:255', 'unique:students,email', 'unique:users,email'],
            'phone'      => ['nullable', 'string', 'max:50'],
            'dob'        => ['nullable', 'date'],
        ]);

        $student = Student::create($validated);

        User::create([
            'name' => trim($validated['first_name'] . ' ' . $validated['last_name']),
            'email' => $validated['email'],
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student created successfully.');
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified student in storage.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'max:255', 'unique:students,email,' . $student->id],
            'phone'      => ['nullable', 'string', 'max:50'],
            'dob'        => ['nullable', 'date'],
        ]);

        $oldEmail = $student->email;
        $student->update($validated);

        $user = User::where('email', $oldEmail)->first();
        if ($user) {
            $user->name = trim($validated['first_name'] . ' ' . $validated['last_name']);
            $user->email = $validated['email'];
            $user->role = 'student';
            $user->save();
        } else {
            // Create user if missing
            User::create([
                'name' => trim($validated['first_name'] . ' ' . $validated['last_name']),
                'email' => $validated['email'],
                'password' => Hash::make('password'),
                'role' => 'student',
            ]);
        }

        return redirect()
            ->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    /**
     * Remove the specified student from storage.
     */
    public function destroy(Student $student)
    {
        $email = $student->email;
        $student->delete();
        User::where('email', $email)->where('role', 'student')->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }

    /**
     * Custom action: show all courses for a given student.
     */
    public function courses(Student $student)
    {
        // Load courses through the enrollments pivot relationship
        $student->load('courses');

        return view('students.courses', [
            'student' => $student,
            'courses' => $student->courses,
        ]);
    }
}
