<?php

namespace App\Http\Controllers;

use App\Models\TeachingSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherScheduleController extends Controller
{
    public function index()
    {
        $teacherId = Auth::id();

        $schedules = TeachingSchedule::with('course')
            ->where('teacher_id', $teacherId)
            ->orderBy('day_of_week')
            ->orderBy('starts_at')
            ->get();

        return view('teacher.schedule', compact('schedules'));
    }
}
