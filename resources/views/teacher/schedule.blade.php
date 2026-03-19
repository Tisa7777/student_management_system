<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-900 leading-tight">
                    My Teaching Schedule
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    View your assigned classes and time slots.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="card">
                <div class="card-body">
                    @if($schedules->isEmpty())
                        <p class="text-sm text-gray-500">No schedules assigned yet.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="text-left text-gray-500">
                                        <th class="py-2">Course</th>
                                        <th class="py-2">Day</th>
                                        <th class="py-2">Time</th>
                                        <th class="py-2">Room</th>
                                        <th class="py-2">Notes</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    @foreach($schedules as $schedule)
                                        <tr>
                                            <td class="py-3 font-semibold text-gray-800">{{ $schedule->course?->title }}</td>
                                            <td class="py-3">{{ $schedule->day_of_week }}</td>
                                            <td class="py-3">{{ $schedule->starts_at }} - {{ $schedule->ends_at }}</td>
                                            <td class="py-3">{{ $schedule->room ?? '-' }}</td>
                                            <td class="py-3 text-gray-500">{{ $schedule->notes ?? '-' }}</td>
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
