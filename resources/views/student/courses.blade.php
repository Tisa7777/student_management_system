<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-900 leading-tight">
                    My Courses
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    View your enrolled courses and assigned teachers.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="card">
                <div class="card-body">
                    @if(!$student)
                        <p class="text-sm text-gray-500">
                            No student profile found for this account. Please contact the admin to link your student record.
                        </p>
                    @elseif($courses->isEmpty())
                        <p class="text-sm text-gray-500">
                            You are not enrolled in any courses yet.
                        </p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="text-left text-gray-500">
                                        <th class="py-2">Course</th>
                                        <th class="py-2">Code</th>
                                        <th class="py-2">Teachers</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    @foreach($courses as $course)
                                        <tr>
                                            <td class="py-3 font-semibold text-gray-800">{{ $course->title }}</td>
                                            <td class="py-3">{{ $course->code }}</td>
                                            <td class="py-3">
                                                @if($course->teachers->isEmpty())
                                                    <span class="text-gray-500">Not assigned</span>
                                                @else
                                                    <div class="flex flex-wrap gap-2">
                                                        @foreach($course->teachers as $teacher)
                                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                                                                {{ $teacher->name }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="card-title">Class Schedule</h3>
                            <p class="card-subtitle">Times and rooms for your courses.</p>
                        </div>
                    </div>

                    @if($schedules->isEmpty())
                        <p class="mt-4 text-sm text-gray-500">No schedule details available yet.</p>
                    @else
                        <div class="mt-4 overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="text-left text-gray-500">
                                        <th class="py-2">Course</th>
                                        <th class="py-2">Teacher</th>
                                        <th class="py-2">Day</th>
                                        <th class="py-2">Time</th>
                                        <th class="py-2">Room</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    @foreach($schedules as $schedule)
                                        <tr>
                                            <td class="py-3 font-semibold text-gray-800">{{ $schedule->course?->title }}</td>
                                            <td class="py-3">{{ $schedule->teacher?->name ?? '-' }}</td>
                                            <td class="py-3">{{ $schedule->day_of_week }}</td>
                                            <td class="py-3">{{ $schedule->starts_at }} - {{ $schedule->ends_at }}</td>
                                            <td class="py-3">{{ $schedule->room ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
