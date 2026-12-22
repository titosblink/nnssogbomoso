@include('dashboard.header')
@include('dashboard.sidebar')
@include('dashboard.topbar')

<div>
    <div class="flex items-center gap-3 mb-5">
        <form method="GET" action="{{ route('search') }}" class="flex-1 flex gap-2 max-w-lg">
            <input type="text" name="q" value="{{ $q }}" placeholder="Search by name or student ID…"
                class="flex-1 border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700">Search</button>
        </form>
    </div>

    @if(strlen($q) < 2)
    <p class="text-gray-400 text-sm">Enter at least 2 characters to search.</p>
    @elseif($results->isEmpty())
    <div class="bg-white rounded-xl border border-gray-200 p-10 text-center">
        <p class="text-gray-500 font-medium">No students found for "<strong>{{ $q }}</strong>".</p>
    </div>
    @else
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-sm font-bold text-gray-800">Search Results for "{{ $q }}"</h2>
            <span class="text-xs text-gray-400">{{ $results->count() }} student(s) found</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase tracking-wide text-gray-500">
                        <th class="text-left px-5 py-3 font-semibold">Student ID</th>
                        <th class="text-left px-4 py-3 font-semibold">Name</th>
                        <th class="text-center px-4 py-3 font-semibold">Class</th>
                        <th class="text-center px-4 py-3 font-semibold">Gender</th>
                        <th class="text-center px-4 py-3 font-semibold">House</th>
                        <th class="text-center px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($results as $stu)
                    <tr class="hover:bg-blue-50/40 transition-colors">
                        <td class="px-5 py-3 font-mono text-xs text-gray-600">{{ $stu->studentid }}</td>
                        <td class="px-4 py-3 font-semibold text-gray-800">{{ $stu->surname }} {{ $stu->othername }}</td>
                        <td class="text-center px-4 py-3">
                            <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full font-semibold">{{ $stu->clas }}</span>
                        </td>
                        <td class="text-center px-4 py-3 text-gray-600">{{ $stu->gender }}</td>
                        <td class="text-center px-4 py-3 text-gray-600">{{ $stu->house ?: '—' }}</td>
                        <td class="text-center px-4 py-3 flex items-center justify-center gap-2">
                            <a href="{{ route('viewstudent', $stu->id) }}" class="text-xs text-blue-600 hover:underline font-medium">View</a>
                            <span class="text-gray-300">|</span>
                            <a href="{{ route('viewresult', $stu->id) }}" class="text-xs text-emerald-600 hover:underline font-medium">Result</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>

@include('dashboard.footer')
