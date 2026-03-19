<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-900 leading-tight">
                    Courses
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Manage all courses offered in the system.
                </p>
            </div>

            <a href="{{ route('courses.create') }}" class="btn-primary">
                + Add Course
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="rounded-md bg-emerald-50 px-4 py-3 text-sm text-emerald-800 border border-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-md bg-rose-50 px-4 py-3 text-sm text-rose-800 border border-rose-200">
                    {{ session('error') }}
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="overflow-x-auto">
                        <table class="table-sms">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Code</th>
                                <th>Title</th>
                                <th>Teachers</th>
                                <th>Credits</th>
                                <th class="text-right">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($courses as $course)
                                <tr>
                                    <td>{{ $course->id }}</td>
                                    <td>{{ $course->code }}</td>
                                    <td>{{ $course->title }}</td>
                                    <td>
                                        @if($course->teachers->isEmpty())
                                            <span class="text-slate-500">Not assigned</span>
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
                                    <td>{{ $course->credits }}</td>
                                    <td>
                                        <div class="table-actions justify-end">
                                            <a href="{{ route('courses.edit', $course) }}" class="btn-ghost btn-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('courses.destroy', $course) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Delete this course?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn-danger btn-sm">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-6 text-sm text-slate-500 italic">
                                        No courses found.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($courses->hasPages())
                        <div class="mt-4">
                            {{ $courses->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
