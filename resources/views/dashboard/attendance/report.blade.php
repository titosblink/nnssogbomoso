@include('dashboard.header')
@include('dashboard.sidebar')
@include('dashboard.topbar')

<div>
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('attendance') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-800">Attendance Report</h1>
    </div>

    <form method="GET" action="{{ route('attendance.report') }}" class="flex flex-wrap gap-3 mb-5 bg-white rounded-xl border border-gray-200 p-4">
        <div class="flex items-center gap-2">
            <label class="text-sm font-medium text-gray-600">Class:</label>
            <select name="class_name" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
                @foreach($classes as $cls)
                <option value="{{ $cls->name }}" {{ $cls->name == $selectedClass ? 'selected' : '' }}>{{ $cls->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-2">
            <label class="text-sm font-medium text-gray-600">Month:</label>
            <input type="month" name="month" value="{{ $filterMonth }}" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
        </div>
        <button class="bg-blue-600 text-white px-4 py-1.5 rounded-lg text-sm font-semibold hover:bg-blue-700">Filter</button>
    </form>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-100">
            <h2 class="text-sm font-bold text-gray-800">{{ $selectedClass }} &mdash; {{ \Carbon\Carbon::parse($filterMonth . '-01')->format('F Y') }}</h2>
            <p class="text-xs text-gray-400 mt-0.5">{{ $students->count() }} students &middot; {{ count($dates) }} school days tracked</p>
        </div>
        <div class="overflow-x-auto">
            <table class="text-xs whitespace-nowrap w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="text-left px-4 py-2.5 font-semibold text-gray-600 sticky left-0 bg-gray-50">#</th>
                        <th class="text-left px-4 py-2.5 font-semibold text-gray-600 sticky left-8 bg-gray-50">Name</th>
                        <th class="text-center px-3 py-2.5 font-semibold text-emerald-600">Present</th>
                        <th class="text-center px-3 py-2.5 font-semibold text-amber-600">Late</th>
                        <th class="text-center px-3 py-2.5 font-semibold text-red-500">Absent</th>
                        @foreach($dates as $d)
                        <th class="text-center px-2 py-2.5 font-medium text-gray-500">{{ \Carbon\Carbon::parse($d)->format('d') }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($summary as $i => $row)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-2 text-gray-400 sticky left-0 bg-white">{{ $i+1 }}</td>
                        <td class="px-4 py-2 font-medium text-gray-800 sticky left-8 bg-white">{{ $row['stu']->surname }} {{ $row['stu']->othername }}</td>
                        <td class="text-center px-3 py-2 text-emerald-600 font-semibold">{{ $row['present'] }}</td>
                        <td class="text-center px-3 py-2 text-amber-600 font-semibold">{{ $row['late'] }}</td>
                        <td class="text-center px-3 py-2 text-red-500 font-semibold">{{ $row['absent'] }}</td>
                        @foreach($dates as $d)
                        @php $s = $row['byDate'][$d]->status ?? null; @endphp
                        <td class="text-center px-2 py-2">
                            @if($s === 'present') <span class="text-emerald-500">●</span>
                            @elseif($s === 'late')    <span class="text-amber-400">◑</span>
                            @elseif($s === 'absent')  <span class="text-red-400">●</span>
                            @else <span class="text-gray-200">-</span>
                            @endif
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-gray-100 flex gap-4 text-xs text-gray-500">
            <span><span class="text-emerald-500">●</span> Present</span>
            <span><span class="text-amber-400">◑</span> Late</span>
            <span><span class="text-red-400">●</span> Absent</span>
            <span><span class="text-gray-300">-</span> Not recorded</span>
        </div>
    </div>
</div>

@include('dashboard.footer')
