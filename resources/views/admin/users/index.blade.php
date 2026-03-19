<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-900 leading-tight">Users</h2>
                <p class="mt-1 text-sm text-gray-500">Manage user roles.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="btn-primary">
                + Add User
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-[28px] border border-slate-200 bg-gradient-to-br from-indigo-50 via-white to-rose-50 shadow-[0_25px_70px_-45px_rgba(15,23,42,0.45)]">
                <div class="absolute inset-0 pointer-events-none">
                    <div class="absolute -top-24 -right-24 h-64 w-64 rounded-full bg-gradient-to-tr from-indigo-300 via-sky-200 to-transparent blur-3xl opacity-80"></div>
                    <div class="absolute top-10 left-1/3 h-48 w-48 rounded-full bg-gradient-to-tr from-fuchsia-200 via-rose-200 to-transparent blur-3xl opacity-70"></div>
                    <div class="absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-gradient-to-tr from-emerald-200 via-lime-200 to-transparent blur-3xl opacity-70"></div>
                </div>
                <div class="relative p-6 sm:p-8 space-y-8">
                    @if(session('success'))
                        <div class="mb-4 rounded-md bg-emerald-50 px-4 py-3 text-sm text-emerald-800 border border-emerald-200">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="mb-4 rounded-md bg-rose-50 px-4 py-3 text-sm text-rose-800 border border-rose-200">
                            {{ session('error') }}
                        </div>
                    @endif

                    @php
                        $grouped = $users->groupBy('role');
                    @endphp

                    <div class="grid gap-4 lg:grid-cols-3">
                        @php
                            $roleMeta = [
                                'admin' => [
                                    'label' => 'Admins',
                                    'desc' => 'Full system control',
                                    'bg' => 'linear-gradient(135deg, #0f172a, #2563eb 55%, #38bdf8)',
                                    'chip' => 'linear-gradient(135deg, #1e293b, #38bdf8)',
                                ],
                                'teacher' => [
                                    'label' => 'Teachers',
                                    'desc' => 'Classes & schedules',
                                    'bg' => 'linear-gradient(135deg, #064e3b, #10b981 55%, #34d399)',
                                    'chip' => 'linear-gradient(135deg, #059669, #34d399)',
                                ],
                                'student' => [
                                    'label' => 'Students',
                                    'desc' => 'Courses & enrollments',
                                    'bg' => 'linear-gradient(135deg, #4c1d95, #8b5cf6 55%, #ec4899)',
                                    'chip' => 'linear-gradient(135deg, #7c3aed, #ec4899)',
                                ],
                            ];
                        @endphp
                        @foreach ($roleMeta as $roleKey => $meta)
                            <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                                <div class="h-2 w-full" style="background: {{ $meta['bg'] }};"></div>
                                <div class="p-5">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-[11px] font-semibold uppercase tracking-[0.35em] text-slate-500">
                                                {{ $meta['label'] }}
                                            </p>
                                            <p class="mt-2 text-3xl font-semibold text-slate-900">
                                                {{ $grouped->get($roleKey, collect())->count() }}
                                            </p>
                                            <p class="mt-2 text-xs text-slate-600">{{ $meta['desc'] }}</p>
                                        </div>
                                        <div class="h-12 w-12 rounded-2xl text-white flex items-center justify-center text-lg font-semibold shadow-md"
                                             style="background: {{ $meta['chip'] }};">
                                            {{ strtoupper(substr($roleKey, 0, 1)) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="grid gap-6">
                        @forelse(['admin', 'teacher', 'student'] as $roleKey)
                            @php
                                $roleColors = [
                                    'admin' => ['bg' => '#1e293b', 'accent' => '#38bdf8'],
                                    'teacher' => ['bg' => '#059669', 'accent' => '#34d399'],
                                    'student' => ['bg' => '#6366f1', 'accent' => '#a78bfa'],
                                ];
                                $rc = $roleColors[$roleKey];
                            @endphp
                            <div class="rounded-2xl border border-slate-200 bg-white/90 p-5 shadow-sm">
                                <div class="mb-4 rounded-xl px-4 py-3 text-white"
                                     style="background: linear-gradient(135deg, {{ $rc['bg'] }}, {{ $rc['accent'] }});">
                                    <div>
                                        <h3 class="text-sm font-semibold uppercase tracking-wider text-white/90">
                                            {{ ucfirst($roleKey) }}s
                                        </h3>
                                        <p class="text-xs text-white/80">
                                            {{ $grouped->get($roleKey, collect())->count() }} total
                                        </p>
                                    </div>
                                </div>

                                <div class="space-y-3">
                                    @forelse($grouped->get($roleKey, collect()) as $user)
                                        <div class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white/90 px-4 py-3 shadow-sm sm:flex-row sm:items-center sm:justify-between"
                                             style="box-shadow: inset 4px 0 0 {{ $rc['accent'] }};">
                                            <div class="flex items-center gap-3">
                                                <div class="h-10 w-10 rounded-full text-white flex items-center justify-center text-sm font-semibold shadow"
                                                     style="background: linear-gradient(135deg, {{ $rc['bg'] }}, {{ $rc['accent'] }});">
                                                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                                </div>
                                                <div>
                                                    <p class="text-sm font-semibold text-slate-900">{{ $user->name }}</p>
                                                    <p class="text-xs text-slate-500">{{ $user->email }}</p>
                                                </div>
                                            </div>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="flex items-center gap-2">
                                                    @csrf
                                                    @method('PUT')
                                                    <select name="role" class="rounded-full border border-slate-200 bg-white/90 px-3 py-1 text-xs font-semibold text-slate-700 shadow-sm">
                                                        @foreach(['admin','teacher','student'] as $role)
                                                            <option value="{{ $role }}" @selected($user->role === $role)>
                                                                {{ ucfirst($role) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <button type="submit"
                                                            class="inline-flex items-center rounded-full px-4 py-2 text-xs font-semibold text-white shadow"
                                                            style="background: linear-gradient(135deg, {{ $rc['bg'] }}, {{ $rc['accent'] }});">
                                                        Update
                                                    </button>
                                                </form>
                                                @if($user->role !== 'admin')
                                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                                          onsubmit="return confirmDeleteUser()">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="inline-flex items-center rounded-full border border-rose-200 bg-rose-50 px-4 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                                            Delete
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <div class="rounded-xl border border-dashed border-slate-200 px-4 py-6 text-center text-sm text-slate-500">
                                            No {{ $roleKey }}s found.
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        @empty
                            <div class="py-6 text-center text-gray-500">No users found.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDeleteUser() {
            if (!confirm('Delete this user? This cannot be undone.')) {
                return false;
            }
            const answer = prompt('Type DELETE to confirm.');
            return answer && answer.toUpperCase() === 'DELETE';
        }
    </script>
</x-app-layout>
