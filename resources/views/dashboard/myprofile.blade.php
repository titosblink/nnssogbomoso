@include('dashboard.header')
@include('dashboard.sidebar')
@include('dashboard.topbar')

<div class="space-y-4">

    {{-- Profile header --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="w-16 h-16 rounded-xl bg-blue-600 flex items-center justify-center text-white text-2xl font-bold shrink-0">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div class="flex-1">
                <h2 class="text-lg font-bold text-gray-900">{{ $user->name }}</h2>
                <div class="flex items-center gap-2 mt-1 flex-wrap">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">{{ $user->status }}</span>
                    <span class="text-xs text-gray-400">{{ $user->email }}</span>
                </div>
                <p class="text-xs text-gray-400 mt-1">{{ $term }} Term &mdash; {{ $currentSession }} Session</p>
            </div>
            <a href="{{ route('changepassword') }}" class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-200 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                Change Password
            </a>
        </div>
    </div>

    {{-- Summary stats --}}
    @php
        $totalSubjects = $subjectAssignments->count();
        $totalStudents = $subjectAssignments->sum('total_students');
        $totalScored   = $subjectAssignments->sum('scored_students');
        $classTaught   = $classAssignments->count();
    @endphp
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Subjects Assigned</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">{{ $totalSubjects }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Class Teacher Of</p>
            <p class="text-2xl font-bold text-violet-600 mt-1">{{ $classTaught }}</p>
            <p class="text-xs text-gray-400">{{ $classTaught === 1 ? 'class' : 'classes' }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Scores Entered</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $totalScored }}</p>
            <p class="text-xs text-gray-400">of {{ $totalStudents }} slots</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Pending</p>
            @php $pending = max(0, $totalStudents - $totalScored); @endphp
            <p class="text-2xl font-bold {{ $pending > 0 ? 'text-red-500' : 'text-gray-300' }} mt-1">{{ $pending }}</p>
            <p class="text-xs text-gray-400">{{ $pending > 0 ? 'scores to enter' : 'all done!' }}</p>
        </div>
    </div>

    {{-- Class teacher assignments --}}
    @if($classAssignments->isNotEmpty())
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-900">My Class Teacher Assignment</h3>
            <p class="text-xs text-gray-400 mt-0.5">You are the class teacher for these classes</p>
        </div>
        <div class="p-6 flex flex-wrap gap-3">
            @foreach($classAssignments as $ca)
            <a href="{{ route('students') }}" class="flex items-center gap-3 px-4 py-3 bg-violet-50 border border-violet-200 rounded-xl hover:bg-violet-100 transition-colors group">
                <div class="w-9 h-9 bg-violet-600 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-violet-800">{{ $ca->class_name }}</p>
                    <p class="text-xs text-violet-500">Class Teacher</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Subject assignments with progress --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-semibold text-gray-900">My Subject Assignments</h3>
                <p class="text-xs text-gray-400 mt-0.5">Score entry progress for {{ $term }} Term, {{ $currentSession }}</p>
            </div>
            <a href="{{ route('studentassessment') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 text-white rounded-lg text-xs font-semibold hover:bg-blue-700 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 11l3 3L22 4"/></svg>
                Enter Scores
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Subject</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Class</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Progress</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($subjectAssignments as $row)
                    @php
                        $total  = $row->total_students ?? 0;
                        $scored = $row->scored_students ?? 0;
                        $pct    = $total > 0 ? round(($scored / $total) * 100) : 0;
                        if ($scored === 0)        { $badge = ['Not Started', 'bg-red-100 text-red-700']; }
                        elseif ($scored < $total) { $badge = ['Partial — ' . $scored . '/' . $total, 'bg-amber-100 text-amber-700']; }
                        else                      { $badge = ['Complete', 'bg-green-100 text-green-700']; }
                    @endphp
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $row->subject_name }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">{{ $row->class_name }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2 justify-center">
                                <div class="flex-1 max-w-[120px] bg-gray-100 rounded-full h-1.5">
                                    <div class="h-1.5 rounded-full {{ $pct === 100 ? 'bg-green-500' : ($pct > 0 ? 'bg-amber-400' : 'bg-red-300') }}"
                                         style="width: {{ $pct }}%"></div>
                                </div>
                                <span class="text-xs text-gray-500 w-12 text-right">{{ $scored }}/{{ $total }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge[1] }}">{{ $badge[0] }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('subjectscores', [$row->class_id, $row->subjectsId]) }}"
                                class="inline-flex items-center gap-1 px-2.5 py-1 bg-blue-50 text-blue-700 rounded-lg text-xs font-semibold hover:bg-blue-600 hover:text-white transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Enter
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12 text-center text-gray-400 text-sm">No subjects assigned yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@include('dashboard.footer')
