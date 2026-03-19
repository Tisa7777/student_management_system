<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-900 leading-tight">Add Schedule</h2>
                <p class="mt-1 text-sm text-gray-500">Assign a teacher to a course and time.</p>
            </div>
            <a href="{{ route('admin.schedules.index') }}" class="btn-ghost">← Back</a>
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

                    <form method="POST" action="{{ route('admin.schedules.store') }}" class="space-y-6">
                        @csrf

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Teacher</label>
                            <select name="teacher_id" id="teacher_select"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="">Select teacher</option>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}"
                                            data-courses='@json($teacher->coursesTaught->map(fn($c) => ["id" => $c->id, "title" => $c->title, "code" => $c->code]))'
                                            @selected(old('teacher_id') == $teacher->id)>
                                        {{ $teacher->name }} ({{ $teacher->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Course</label>
                            <select name="course_id" id="course_select"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="">Select course</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}"
                                            data-teachers='@json($course->teachers->map(fn($t) => ["id" => $t->id, "name" => $t->name, "email" => $t->email]))'
                                            @selected(old('course_id') == $course->id)>
                                        {{ $course->title }} ({{ $course->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Day of Week</label>
                                <select name="day_of_week"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
                                        <option value="{{ $day }}" @selected(old('day_of_week') == $day)>
                                            {{ $day }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Room</label>
                                <select name="room"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    @foreach(['G01','G02','G03','G04','G05'] as $room)
                                        <option value="{{ $room }}" @selected(old('room') === $room)>{{ $room }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Session</label>
                                <select id="session_select"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    <optgroup label="Morning">
                                        <option value="07:00|08:30">07:00 - 08:30 (Session 1)</option>
                                        <option value="08:45|10:15">08:45 - 10:15 (Session 2)</option>
                                        <option value="10:30|12:00">10:30 - 12:00 (Session 3)</option>
                                    </optgroup>
                                    <optgroup label="Afternoon">
                                        <option value="13:00|14:30">13:00 - 14:30 (Session 1)</option>
                                        <option value="14:45|16:15">14:45 - 16:15 (Session 2)</option>
                                        <option value="16:30|18:00">16:30 - 18:00 (Session 3)</option>
                                    </optgroup>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Starts At</label>
                                <input type="time" name="starts_at" value="{{ old('starts_at', '07:00') }}"
                                       id="starts_at" readonly
                                       class="mt-1 block w-full rounded-md border-gray-300 bg-slate-50 shadow-sm text-sm">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Ends At</label>
                                <input type="time" name="ends_at" value="{{ old('ends_at', '08:30') }}"
                                       id="ends_at" readonly
                                       class="mt-1 block w-full rounded-md border-gray-300 bg-slate-50 shadow-sm text-sm">
                                <p class="mt-1 text-xs text-gray-500">Session length is fixed at 1h 30m.</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Shift</label>
                                <input type="text" id="shift_label" readonly
                                       class="mt-1 block w-full rounded-md border-gray-300 bg-slate-50 shadow-sm text-sm"
                                       value="Morning">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Notes</label>
                            <textarea name="notes" rows="3"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">{{ old('notes') }}</textarea>
                        </div>

                        <div class="flex justify-end gap-3">
                            <a href="{{ route('admin.schedules.index') }}" class="btn-ghost">Cancel</a>
                            <button type="submit" class="btn-primary">Save Schedule</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const sessionSelect = document.getElementById('session_select');
        const startsAt = document.getElementById('starts_at');
        const endsAt = document.getElementById('ends_at');
        const shiftLabel = document.getElementById('shift_label');
        function applySession(value) {
            if (!value) return;
            const [start, end] = value.split('|');
            startsAt.value = start;
            endsAt.value = end;
            shiftLabel.value = start < '12:00' ? 'Morning' : 'Afternoon';
        }
        if (sessionSelect) {
            applySession(sessionSelect.value);
            sessionSelect.addEventListener('change', (e) => applySession(e.target.value));
        }
        const teacherSelect = document.getElementById('teacher_select');
        const courseSelect = document.getElementById('course_select');
        const allTeacherOptions = teacherSelect ? Array.from(teacherSelect.options) : [];
        const allCourseOptions = courseSelect ? Array.from(courseSelect.options) : [];

        function populateSelect(selectEl, options, placeholderText) {
            selectEl.innerHTML = '';
            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = placeholderText;
            selectEl.appendChild(placeholder);
            options.forEach((opt) => selectEl.appendChild(opt));
        }

        function filterCoursesByTeacher() {
            if (!teacherSelect || !courseSelect) return;
            const selected = teacherSelect.selectedOptions[0];
            const data = selected ? selected.getAttribute('data-courses') : null;
            const courses = data ? JSON.parse(data) : [];
            const current = courseSelect.value;

            if (courses.length === 0) {
                populateSelect(courseSelect, allCourseOptions.filter(o => o.value), 'Select course');
            } else {
                const opts = courses.map((c) => {
                    const opt = document.createElement('option');
                    opt.value = c.id;
                    opt.textContent = `${c.title} (${c.code})`;
                    return opt;
                });
                populateSelect(courseSelect, opts, 'Select course');
            }

            if (current) {
                courseSelect.value = current;
            }
        }

        function filterTeachersByCourse() {
            if (!teacherSelect || !courseSelect) return;
            const selected = courseSelect.selectedOptions[0];
            const data = selected ? selected.getAttribute('data-teachers') : null;
            const teachers = data ? JSON.parse(data) : [];
            const current = teacherSelect.value;

            if (teachers.length === 0) {
                populateSelect(teacherSelect, allTeacherOptions.filter(o => o.value), 'Select teacher');
            } else {
                const opts = teachers.map((t) => {
                    const opt = document.createElement('option');
                    opt.value = t.id;
                    opt.textContent = `${t.name} (${t.email})`;
                    return opt;
                });
                populateSelect(teacherSelect, opts, 'Select teacher');
            }

            if (current && Array.from(teacherSelect.options).some(o => o.value === current)) {
                teacherSelect.value = current;
            } else if (teachers.length === 1) {
                teacherSelect.value = teachers[0].id;
            }
        }

        if (teacherSelect && courseSelect) {
            teacherSelect.addEventListener('change', filterCoursesByTeacher);
            courseSelect.addEventListener('change', filterTeachersByCourse);
            filterCoursesByTeacher();
            filterTeachersByCourse();
        }
    </script>
</x-app-layout>
