<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\TeachingSchedule;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = TeachingSchedule::with(['teacher', 'course'])
            ->orderBy('day_of_week')
            ->orderBy('starts_at')
            ->get();

        return view('admin.schedules.index', compact('schedules'));
    }

    public function create()
    {
        $teachers = User::where('role', 'teacher')->with('coursesTaught')->orderBy('name')->get();
        $courses = Course::with('teachers')->orderBy('title')->get();

        return view('admin.schedules.create', compact('teachers', 'courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => ['required', 'exists:users,id'],
            'course_id' => ['required', 'exists:courses,id'],
            'day_of_week' => ['required', 'string', 'max:20'],
            'starts_at' => ['required'],
            'ends_at' => ['nullable'],
            'room' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $allowed = [
            '07:00' => '08:30',
            '08:45' => '10:15',
            '10:30' => '12:00',
            '13:00' => '14:30',
            '14:45' => '16:15',
            '16:30' => '18:00',
        ];

        if (!array_key_exists($validated['starts_at'], $allowed)) {
            return back()->withErrors(['starts_at' => 'Start time must be one of the allowed sessions.'])->withInput();
        }

        $validated['ends_at'] = $allowed[$validated['starts_at']];

        if (empty($validated['ends_at'])) {
            $validated['ends_at'] = Carbon::parse($validated['starts_at'])->addMinutes(90)->format('H:i');
        }

        TeachingSchedule::create($validated);

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Schedule created successfully.');
    }

    public function edit(TeachingSchedule $schedule)
    {
        $teachers = User::where('role', 'teacher')->with('coursesTaught')->orderBy('name')->get();
        $courses = Course::with('teachers')->orderBy('title')->get();

        return view('admin.schedules.edit', compact('schedule', 'teachers', 'courses'));
    }

    public function update(Request $request, TeachingSchedule $schedule)
    {
        $validated = $request->validate([
            'teacher_id' => ['required', 'exists:users,id'],
            'course_id' => ['required', 'exists:courses,id'],
            'day_of_week' => ['required', 'string', 'max:20'],
            'starts_at' => ['required'],
            'ends_at' => ['nullable'],
            'room' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $allowed = [
            '07:00' => '08:30',
            '08:45' => '10:15',
            '10:30' => '12:00',
            '13:00' => '14:30',
            '14:45' => '16:15',
            '16:30' => '18:00',
        ];

        if (!array_key_exists($validated['starts_at'], $allowed)) {
            return back()->withErrors(['starts_at' => 'Start time must be one of the allowed sessions.'])->withInput();
        }

        $validated['ends_at'] = $allowed[$validated['starts_at']];

        if (empty($validated['ends_at'])) {
            $validated['ends_at'] = Carbon::parse($validated['starts_at'])->addMinutes(90)->format('H:i');
        }

        $schedule->update($validated);

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Schedule updated successfully.');
    }

    public function destroy(TeachingSchedule $schedule)
    {
        $schedule->delete();

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Schedule deleted successfully.');
    }
}
