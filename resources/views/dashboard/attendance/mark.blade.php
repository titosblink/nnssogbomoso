@include('dashboard.header')
@include('dashboard.sidebar')
@include('dashboard.topbar')

<div>
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('attendance') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-gray-800">Mark Attendance</h1>
            <p class="text-xs text-gray-500 mt-0.5">{{ $term }} Term &middot; {{ $session }}</p>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg text-sm font-medium">{{ session('success') }}</div>
    @endif

    {{-- Filter bar --}}
    <form method="GET" action="{{ route('attendance.mark') }}" class="flex flex-wrap gap-3 mb-5 bg-white rounded-xl border border-gray-200 p-4">
        <div class="flex items-center gap-2">
            <label class="text-sm font-medium text-gray-600">Class:</label>
            <select name="class_name" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
                @foreach($classes as $cls)
                <option value="{{ $cls->name }}" {{ $cls->name == $selectedClass ? 'selected' : '' }}>{{ $cls->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-2">
            <label class="text-sm font-medium text-gray-600">Date:</label>
            <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()"
                class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
        </div>
    </form>

    @if($students->isEmpty())
    <div class="bg-white rounded-xl border border-gray-200 p-10 text-center text-gray-400">No students in {{ $selectedClass }}.</div>
    @else
    <form action="{{ route('attendance.save') }}" method="POST">
        @csrf
        <input type="hidden" name="class_name" value="{{ $selectedClass }}">
        <input type="hidden" name="date" value="{{ $date }}">

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mb-4">
            <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-gray-800">{{ $selectedClass }} &mdash; {{ \Carbon\Carbon::parse($date)->format('l, d F Y') }}</h2>
                <div class="flex gap-2 text-xs">
                    <button type="button" onclick="markAll('present')" class="px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded font-semibold hover:bg-emerald-200">All Present</button>
                    <button type="button" onclick="markAll('absent')" class="px-2.5 py-1 bg-red-100 text-red-600 rounded font-semibold hover:bg-red-200">All Absent</button>
                </div>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase tracking-wide text-gray-500">
                        <th class="text-left px-5 py-3 font-semibold">#</th>
                        <th class="text-left px-4 py-3 font-semibold">Student Name</th>
                        <th class="text-left px-4 py-3 font-semibold">Student ID</th>
                        <th class="text-center px-4 py-3 font-semibold">Present</th>
                        <th class="text-center px-4 py-3 font-semibold">Late</th>
                        <th class="text-center px-4 py-3 font-semibold">Absent</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($students as $i => $stu)
                    @php $cur = $existing->get($stu->id)?->status ?? 'present'; @endphp
                    <tr class="hover:bg-gray-50 transition-colors attendance-row" data-id="{{ $stu->id }}">
                        <td class="px-5 py-2.5 text-gray-400">{{ $i+1 }}</td>
                        <td class="px-4 py-2.5 font-medium text-gray-800">{{ $stu->surname }} {{ $stu->othername }}</td>
                        <td class="px-4 py-2.5 text-gray-500 text-xs font-mono">{{ $stu->studentid }}</td>
                        <td class="text-center px-4 py-2.5">
                            <input type="radio" name="status[{{ $stu->id }}]" value="present" class="att-radio w-4 h-4 text-emerald-600" {{ $cur === 'present' ? 'checked' : '' }}>
                        </td>
                        <td class="text-center px-4 py-2.5">
                            <input type="radio" name="status[{{ $stu->id }}]" value="late" class="att-radio w-4 h-4 text-amber-500" {{ $cur === 'late' ? 'checked' : '' }}>
                        </td>
                        <td class="text-center px-4 py-2.5">
                            <input type="radio" name="status[{{ $stu->id }}]" value="absent" class="att-radio w-4 h-4 text-red-500" {{ $cur === 'absent' ? 'checked' : '' }}>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg text-sm transition-colors">
            Save Attendance
        </button>
    </form>
    @endif
</div>

<script>
function markAll(status) {
    document.querySelectorAll('.attendance-row').forEach(row => {
        const radio = row.querySelector(`input[value="${status}"]`);
        if (radio) radio.checked = true;
    });
}
</script>

@include('dashboard.footer')
