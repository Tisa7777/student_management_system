<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-900 leading-tight">Student Dashboard</h2>
                <p class="mt-1 text-sm text-gray-500">Pick the courses you want to study.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="card">
                <div class="card-body">
                    @if(session('success'))
                        <div class="mb-4 rounded-md bg-emerald-50 px-4 py-3 text-sm text-emerald-800 border border-emerald-200">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-4 rounded-md bg-rose-50 px-4 py-3 text-sm text-rose-800 border border-rose-200">
                            <p class="font-semibold mb-1">There were some problems with your input:</p>
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(!$student)
                        <p class="text-sm text-gray-500">
                            No student profile found for this account. Please contact the admin to link your student record.
                        </p>
                    @else
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="card-title">Available Courses</h3>
                                <p class="card-subtitle">Select a course and enroll instantly.</p>
                            </div>
                        </div>

                        @if($availableCourses->isEmpty())
                            <p class="mt-4 text-sm text-gray-500">No courses available to enroll right now.</p>
                        @else
                            <form method="POST" action="{{ route('student.enrollments.store') }}" class="mt-4">
                                @csrf
                                <div class="flex flex-col sm:flex-row gap-3">
                                    <select name="course_id"
                                            class="w-full sm:w-2/3 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                        <option value="">Select a course</option>
                                        @foreach($availableCourses as $course)
                                            <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>
                                                {{ $course->title }} ({{ $course->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn-primary">Enroll</button>
                                </div>
                            </form>
                        @endif
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="card-title">My Enrollments</h3>
                            <p class="card-subtitle">Courses you are currently studying.</p>
                        </div>
                    </div>

                    @if(!$student)
                        <p class="mt-4 text-sm text-gray-500">No enrollments to show.</p>
                    @elseif($courses->isEmpty())
                        <p class="mt-4 text-sm text-gray-500">You are not enrolled in any courses yet.</p>
                    @else
                        <div class="mt-4 overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="text-left text-gray-500">
                                        <th class="py-2">Course</th>
                                        <th class="py-2">Code</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    @foreach($courses as $course)
                                        <tr>
                                            <td class="py-3 font-semibold text-gray-800">{{ $course->title }}</td>
                                            <td class="py-3">{{ $course->code }}</td>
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
