<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-900 leading-tight">Teaching Schedules</h2>
                <p class="mt-1 text-sm text-gray-500">Assign teachers to courses and time slots.</p>
            </div>
            <a href="{{ route('admin.schedules.create') }}" class="btn-primary">+ Add Schedule</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="relative overflow-hidden rounded-[28px] border border-slate-200 bg-gradient-to-br from-indigo-50 via-white to-fuchsia-50 shadow-[0_25px_70px_-45px_rgba(15,23,42,0.45)]">
                <div class="absolute inset-0 pointer-events-none">
                    <div class="absolute -top-24 -right-24 h-64 w-64 rounded-full bg-gradient-to-tr from-indigo-300 via-sky-200 to-transparent blur-3xl opacity-80"></div>
                    <div class="absolute top-12 left-1/3 h-48 w-48 rounded-full bg-gradient-to-tr from-fuchsia-200 via-rose-200 to-transparent blur-3xl opacity-70"></div>
                    <div class="absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-gradient-to-tr from-emerald-200 via-lime-200 to-transparent blur-3xl opacity-70"></div>
                </div>
                <div class="relative p-6 sm:p-8 space-y-6">
                    @if(session('success'))
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="grid gap-4 sm:grid-cols-3">
                        @php
                            $summary = [
                                'total' => $schedules->count(),
                                'morning' => $schedules->filter(fn($s) => $s->starts_at < '12:00')->count(),
                                'afternoon' => $schedules->filter(fn($s) => $s->starts_at >= '12:00')->count(),
                            ];
                        @endphp
                        <div class="rounded-2xl border border-slate-200 bg-white/85 p-5 shadow-sm">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex h-2.5 w-2.5 rounded-full" style="background: #2563eb;"></span>
                                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-slate-500">Total</p>
                            </div>
                            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $summary['total'] }}</p>
                            <p class="mt-2 text-xs text-slate-500">All schedules</p>
                        </div>
                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5 shadow-sm">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex h-2.5 w-2.5 rounded-full" style="background: #10b981;"></span>
                                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-emerald-600">Morning</p>
                            </div>
                            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $summary['morning'] }}</p>
                            <p class="mt-2 text-xs text-emerald-700/80">7:00–12:00</p>
                        </div>
                        <div class="rounded-2xl border border-indigo-200 bg-indigo-50/70 p-5 shadow-sm">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex h-2.5 w-2.5 rounded-full" style="background: #8b5cf6;"></span>
                                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-indigo-600">Afternoon</p>
                            </div>
                            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $summary['afternoon'] }}</p>
                            <p class="mt-2 text-xs text-indigo-700/80">13:00–18:00</p>
                        </div>
                    </div>

                    @php
                        $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
                        $sessions = [
                            ['label' => 'Session 1', 'start' => '07:00', 'end' => '08:30'],
                            ['label' => 'Session 2', 'start' => '08:45', 'end' => '10:15'],
                            ['label' => 'Session 3', 'start' => '10:30', 'end' => '12:00'],
                            ['label' => 'Session 4', 'start' => '13:00', 'end' => '14:30'],
                            ['label' => 'Session 5', 'start' => '14:45', 'end' => '16:15'],
                            ['label' => 'Session 6', 'start' => '16:30', 'end' => '18:00'],
                        ];
                        $map = [];
                        foreach ($schedules as $s) {
                            $start = substr($s->starts_at, 0, 5);
                            $map[$s->day_of_week][$start][] = $s;
                        }
                    @endphp

                    <div class="rounded-2xl border border-slate-200 bg-white/90 p-4 shadow-sm">
                        <div class="mb-4 flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-600">Weekly Timetable</h3>
                                <p class="text-xs text-slate-400">Monday–Saturday, fixed 1h 30m sessions</p>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm border-separate border-spacing-3">
                                <thead>
                                    <tr>
                                        <th class="text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Time</th>
                                        @foreach($days as $day)
                                            <th class="text-left text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $day }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sessions as $session)
                                        <tr>
                                            <td class="align-top">
                                                <div class="rounded-xl border border-slate-200 bg-gradient-to-br from-slate-50 to-white px-3 py-2 shadow-sm">
                                                    <p class="text-xs font-semibold text-slate-700">{{ $session['label'] }}</p>
                                                    <p class="text-[11px] text-slate-500">{{ $session['start'] }} - {{ $session['end'] }}</p>
                                                </div>
                                            </td>
                                            @foreach($days as $day)
                                                <td class="align-top">
                                                    <div class="min-w-[190px] rounded-xl border border-slate-200 bg-white p-2 shadow-sm">
                                                        @if(!empty($map[$day][$session['start']]))
                                                            <div class="space-y-2">
                                                                @foreach($map[$day][$session['start']] as $item)
                                                                    <div class="rounded-lg border border-slate-200 bg-white px-3 py-2 shadow-sm">
                                                                        <div class="flex items-center justify-between">
                                                                            <p class="text-xs font-semibold text-slate-900">{{ $item->course?->title }}</p>
                                                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600">
                                                                                {{ $item->room ?? '-' }}
                                                                            </span>
                                                                        </div>
                                                                        <p class="text-[11px] text-slate-500">{{ $item->teacher?->name }}</p>
                                                                        <div class="mt-2 flex items-center gap-2">
                                                                            <a href="{{ route('admin.schedules.edit', $item) }}"
                                                                               class="text-[11px] font-semibold text-indigo-600 hover:text-indigo-500">Edit</a>
                                                                            <form action="{{ route('admin.schedules.destroy', $item) }}" method="POST"
                                                                                  onsubmit="return confirm('Delete this schedule?')">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit" class="text-[11px] font-semibold text-rose-600 hover:text-rose-500">Delete</button>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        @else
                                                            <p class="text-[11px] text-slate-400">No class</p>
                                                        @endif
                                                    </div>
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
