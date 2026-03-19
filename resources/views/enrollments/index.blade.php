<x-app-layout>
  <x-slot name="header">
      <div class="flex items-center justify-between">
          <div>
              <h2 class="font-semibold text-xl text-gray-900 leading-tight">
                  Enrollments
              </h2>
              <p class="mt-1 text-sm text-gray-500">
                  Track which students are enrolled in which courses.
              </p>
          </div>

          <a href="{{ route('enrollments.create') }}" class="btn-primary">
              + Add Enrollment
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

          <div class="card">
              <div class="card-body">
                  <div class="overflow-x-auto">
                      <table class="table-sms">
                          <thead>
                              <tr>
                                  <th>#</th>
                                  <th>Student</th>
                                  <th>Course</th>
                                  <th>Enrolled At</th>
                                  <th class="text-right">Actions</th>
                              </tr>
                          </thead>
                          <tbody>
                              @forelse($enrollments as $e)
                                  <tr>
                                      <td>{{ $e->id }}</td>
                                      <td>{{ $e->student?->full_name }}</td>
                                      <td>{{ $e->course?->code }} — {{ $e->course?->title }}</td>
                                      <td>{{ optional($e->enrolled_at)->format('Y-m-d') }}</td>
                                      <td>
                                          <div class="table-actions justify-end">
                                              <a href="{{ route('enrollments.edit', $e) }}"
                                                 class="btn-ghost btn-sm">
                                                  Edit
                                              </a>

                                              <form action="{{ route('enrollments.destroy', $e) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Delete this enrollment?')">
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
                                      <td colspan="5" class="text-center py-6 text-sm text-slate-500 italic">
                                          No enrollments found.
                                      </td>
                                  </tr>
                              @endforelse
                          </tbody>
                      </table>
                  </div>

                  @if($enrollments->hasPages())
                      <div class="mt-4">
                          {{ $enrollments->links() }}
                      </div>
                  @endif
              </div>
          </div>
      </div>
  </div>
</x-app-layout>
