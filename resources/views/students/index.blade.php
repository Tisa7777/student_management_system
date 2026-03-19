<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-900 leading-tight">
                    Students
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Manage all students in the system.
                </p>
            </div>

        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="rounded-md bg-emerald-50 px-4 py-3 text-sm text-emerald-800 border border-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="overflow-x-auto">
                        <table class="table-sms">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>DOB</th>
                                <th class="text-right">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($students as $s)
                                <tr>
                                    <td>{{ $s->id }}</td>
                                    <td>{{ $s->full_name }}</td>
                                    <td>{{ $s->email }}</td>
                                    <td>{{ $s->phone }}</td>
                                    <td>{{ $s->dob }}</td>
                                    <td>
                                        <div class="table-actions justify-end">
                                            <a href="{{ route('students.edit', $s) }}" class="btn-ghost btn-sm">
                                                Edit
                                            </a>

                                            <a href="{{ route('students.courses', $s) }}"
                                               class="btn-secondary btn-sm">
                                                Courses
                                            </a>

                                            <form action="{{ route('students.destroy', $s) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Delete this student?')">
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
                                        No students found.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($students->hasPages())
                        <div class="mt-4">
                            {{ $students->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
