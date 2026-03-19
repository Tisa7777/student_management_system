<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-900 leading-tight">Teachers</h2>
                <p class="mt-1 text-sm text-gray-500">Manage all teachers.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="card">
                <div class="card-body">
                    @if(session('success'))
                        <div class="mb-4 rounded-md bg-emerald-50 px-4 py-3 text-sm text-emerald-800 border border-emerald-200">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-500">
                                    <th class="py-2">Name</th>
                                    <th class="py-2">Email</th>
                                    <th class="py-2 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @forelse($teachers as $teacher)
                                    <tr>
                                        <td class="py-3 font-semibold text-gray-800">{{ $teacher->name }}</td>
                                        <td class="py-3">{{ $teacher->email }}</td>
                                        <td class="py-3 text-right">
                                            <div class="inline-flex items-center gap-2">
                                                <a href="{{ route('admin.teachers.edit', $teacher) }}" class="btn-ghost btn-sm">Edit</a>
                                                <form action="{{ route('admin.teachers.destroy', $teacher) }}" method="POST"
                                                      onsubmit="return confirm('Delete this teacher?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-ghost btn-sm text-rose-600">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="py-4 text-center text-gray-500">No teachers found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($teachers->hasPages())
                        <div class="mt-4">
                            {{ $teachers->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
