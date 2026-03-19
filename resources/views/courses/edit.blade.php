<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-900 leading-tight">
                    Edit Course
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Update {{ $course->code }} — {{ $course->title }}.
                </p>
            </div>

            <a href="{{ route('courses.index') }}" class="btn-ghost">
                ← Back to Courses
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

                    <form method="POST" action="{{ route('courses.update', $course) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    Code
                                </label>
                                <input type="text" name="code" value="{{ old('code', $course->code) }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    Credits
                                </label>
                                <input type="number" name="credits" value="{{ old('credits', $course->credits) }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" min="0">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Title
                            </label>
                            <input type="text" name="title" value="{{ old('title', $course->title) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Teachers (optional)
                            </label>
                            <select name="teacher_ids[]" multiple
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm min-h-[120px]">
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}"
                                        @selected(collect(old('teacher_ids', $selectedTeachers))->contains($teacher->id))>
                                        {{ $teacher->name }} ({{ $teacher->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex justify-end gap-3">
                            <a href="{{ route('courses.index') }}" class="btn-ghost">
                                Cancel
                            </a>
                            <button type="submit" class="btn-primary">
                                Update Course
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
