<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-gray-900 leading-tight">
                    Dashboard
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Overview of your Student Management System.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            {{-- Hero --}}
            <section class="relative overflow-hidden rounded-[28px] border border-slate-200 bg-white shadow-[0_20px_80px_-50px_rgba(15,23,42,0.45)]">
                <div class="absolute inset-0">
                    <div class="absolute -top-28 -right-24 h-64 w-64 rounded-full bg-gradient-to-tr from-amber-200 via-rose-200 to-transparent blur-3xl opacity-80"></div>
                    <div class="absolute -bottom-32 -left-20 h-72 w-72 rounded-full bg-gradient-to-tr from-sky-200 via-indigo-200 to-transparent blur-3xl opacity-80"></div>
                    <div class="absolute inset-0 bg-[linear-gradient(110deg,_rgba(15,23,42,0.03),_rgba(15,23,42,0.0)_45%,_rgba(15,23,42,0.04))]"></div>
                </div>

                <div class="relative px-6 py-10 sm:px-10 lg:px-12">
                    <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                        <div class="max-w-2xl">
                            <p class="text-xs font-semibold uppercase tracking-[0.25em] text-slate-500">
                                Student Management System
                            </p>
                            <h1 class="mt-3 text-3xl sm:text-4xl font-semibold text-slate-900">
                                Welcome back, {{ Auth::user()->name }}
                            </h1>
                            <p class="mt-3 text-sm sm:text-base text-slate-600">
                                A clear view of your students, courses, and enrollments with quick access to the tools
                                you use most.
                            </p>
                            <div class="mt-6 flex flex-wrap gap-3">
                                <a href="{{ route('students.index') }}"
                                   class="inline-flex items-center rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-800">
                                    Manage Students
                                </a>
                                <a href="{{ route('courses.index') }}"
                                   class="inline-flex items-center rounded-full border border-slate-200 bg-white px-5 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:border-slate-300 hover:text-slate-900">
                                    Manage Courses
                                </a>
                                <a href="{{ route('enrollments.index') }}"
                                   class="inline-flex items-center rounded-full border border-indigo-200 bg-indigo-50 px-5 py-2 text-sm font-semibold text-indigo-700 shadow-sm hover:bg-indigo-100">
                                    View Enrollments
                                </a>
                            </div>
                        </div>

                        <div class="grid w-full max-w-md grid-cols-3 gap-3 sm:gap-4">
                            <div class="rounded-2xl border border-slate-200 bg-white/80 p-4 shadow-sm">
                                <div class="flex items-center justify-between text-slate-500">
                                    <span class="text-[11px] font-semibold uppercase tracking-[0.2em]">Students</span>
                                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-slate-900 text-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M15 19.127A9.003 9.003 0 0 0 21 12h-3m-6 7a9.003 9.003 0 0 1-6-7H3m9 7v-4.5m0-10.5v-2m0 2a3 3 0 1 1-3 3m3-3a3 3 0 1 0 3 3" />
                                        </svg>
                                    </span>
                                </div>
                                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $studentsCount }}</p>
                            </div>

                            <div class="rounded-2xl border border-slate-200 bg-white/80 p-4 shadow-sm">
                                <div class="flex items-center justify-between text-slate-500">
                                    <span class="text-[11px] font-semibold uppercase tracking-[0.2em]">Courses</span>
                                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-emerald-600 text-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M4 6h16M4 10h10m-4 4h10M6 6v12" />
                                        </svg>
                                    </span>
                                </div>
                                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $coursesCount }}</p>
                            </div>

                            <div class="rounded-2xl border border-slate-200 bg-white/80 p-4 shadow-sm">
                                <div class="flex items-center justify-between text-slate-500">
                                    <span class="text-[11px] font-semibold uppercase tracking-[0.2em]">Enrollments</span>
                                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-indigo-600 text-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M4.5 9.75l7.5-4.5 7.5 4.5m-15 0v4.5l7.5 4.5 7.5-4.5v-4.5" />
                                        </svg>
                                    </span>
                                </div>
                                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $enrollmentsCount }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Quick actions --}}
            <section class="grid gap-6 lg:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Students</p>
                            <h3 class="mt-2 text-lg font-semibold text-slate-900">Manage your roster</h3>
                            <p class="mt-2 text-sm text-slate-600">Review profiles, add new students, and keep details updated.</p>
                        </div>
                    </div>
                    <div class="mt-5 flex gap-3">
                        <a href="{{ route('students.index') }}"
                           class="inline-flex items-center rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                            View Students
                        </a>
                        <a href="{{ route('admin.users.create') }}"
                           class="inline-flex items-center rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:border-slate-300">
                            Add User
                        </a>
                    </div>
                </div>

                <div class="rounded-2xl border border-emerald-100 bg-emerald-50/60 p-6 shadow-sm">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.25em] text-emerald-500">Courses</p>
                        <h3 class="mt-2 text-lg font-semibold text-slate-900">Build the catalog</h3>
                        <p class="mt-2 text-sm text-slate-600">Create new courses and refine schedules quickly.</p>
                    </div>
                    <div class="mt-5 flex gap-3">
                        <a href="{{ route('courses.index') }}"
                           class="inline-flex items-center rounded-full bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                            View Courses
                        </a>
                        <a href="{{ route('courses.create') }}"
                           class="inline-flex items-center rounded-full border border-emerald-200 px-4 py-2 text-xs font-semibold text-emerald-700 hover:border-emerald-300">
                            Add Course
                        </a>
                    </div>
                </div>

                <div class="rounded-2xl border border-indigo-100 bg-indigo-50/60 p-6 shadow-sm">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.25em] text-indigo-500">Enrollments</p>
                        <h3 class="mt-2 text-lg font-semibold text-slate-900">Track registrations</h3>
                        <p class="mt-2 text-sm text-slate-600">See who is enrolled and add new enrollments in seconds.</p>
                    </div>
                    <div class="mt-5 flex gap-3">
                        <a href="{{ route('enrollments.index') }}"
                           class="inline-flex items-center rounded-full bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-700">
                            View Enrollments
                        </a>
                        <a href="{{ route('enrollments.create') }}"
                           class="inline-flex items-center rounded-full border border-indigo-200 px-4 py-2 text-xs font-semibold text-indigo-700 hover:border-indigo-300">
                            Add Enrollment
                        </a>
                    </div>
                </div>
            </section>

            {{-- Insights --}}
            <section class="grid gap-6 lg:grid-cols-[2fr_1fr]">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900">Recent activity</h3>
                            <p class="mt-1 text-sm text-slate-500">Highlights from the last updates in the system.</p>
                        </div>
                        <span class="hidden sm:inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">
                            Coming soon
                        </span>
                    </div>
                    <div class="mt-6 space-y-4 text-sm text-slate-600">
                        <div class="flex items-center justify-between rounded-xl border border-dashed border-slate-200 px-4 py-3">
                            <span>New enrollments, student milestones, and course updates will appear here.</span>
                            <span class="text-xs text-slate-400">Placeholder</span>
                        </div>
                        <div class="flex items-center justify-between rounded-xl border border-dashed border-slate-200 px-4 py-3">
                            <span>Use this panel for quick metrics or admin reminders.</span>
                            <span class="text-xs text-slate-400">Placeholder</span>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-900">System status</h3>
                    <p class="mt-1 text-sm text-slate-500">Snapshot of key totals.</p>
                    <div class="mt-6 space-y-3 text-sm">
                        <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                            <span class="text-slate-600">Active students</span>
                            <span class="font-semibold text-slate-900">{{ $studentsCount }}</span>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                            <span class="text-slate-600">Courses available</span>
                            <span class="font-semibold text-slate-900">{{ $coursesCount }}</span>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                            <span class="text-slate-600">Total enrollments</span>
                            <span class="font-semibold text-slate-900">{{ $enrollmentsCount }}</span>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
