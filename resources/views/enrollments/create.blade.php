<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-900 leading-tight">
                    Add Enrollment
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Enroll a student into a course.
                </p>
            </div>

            <a href="{{ route('enrollments.index') }}" class="btn-ghost">
                ← Back to Enrollments
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="card">
                <div class="card-body">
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

                    <form method="POST" action="{{ route('enrollments.store') }}" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    Student
                                </label>
                                <select name="student_id"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    <option value="">Select a student</option>
                                    @foreach($students as $student)
                                        <option value="{{ $student->id }}"
                                            @selected(old('student_id') == $student->id)>
                                            {{ $student->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    Course
                                </label>
                                <select name="course_id"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    <option value="">Select a course</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}"
                                            @selected(old('course_id') == $course->id)>
                                            {{ $course->code }} — {{ $course->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Enrolled At
                            </label>
                            <input type="date" name="enrolled_at" value="{{ old('enrolled_at') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>

                        <div class="flex justify-end gap-3">
                            <a href="{{ route('enrollments.index') }}" class="btn-ghost">
                                Cancel
                            </a>
                            <button type="submit" class="btn-primary">
                                Save Enrollment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
