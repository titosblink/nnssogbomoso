@include('dashboard.header')
@include('dashboard.sidebar')
@include('dashboard.topbar')

<div class="space-y-6">

        <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold">Welcome back, {{ Auth::user()->name }} 👋</h1>
                <p class="text-blue-100 text-sm mt-1">{{ Auth::user()->status }} &mdash; Nigerian Navy Secondary School, Ogbomoso</p>
            </div>
            <img src="{{ asset('assets/img/logo.png') }}" alt="NNSS" class="w-14 h-14 rounded-full object-cover opacity-90 hidden sm:block">
        </div>
    </div>
    
    @if($termLocked)
    <div class="flex items-center gap-3 px-4 py-3 bg-amber-50 border border-amber-300 rounded-xl text-sm text-amber-800 font-medium">
        <svg class="w-5 h-5 shrink-0 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
        Results are currently <strong class="ml-1">locked</strong>. Only Admin can enter or modify scores. Go to <a href="{{ route('settings') }}" class="underline ml-1">Term Settings</a> to unlock.
    </div>
    @endif

    <!-- Live Statistics Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
        <div class="bg-blue-600 rounded-xl p-4 text-white flex flex-col gap-1">
            <span class="text-2xl font-bold">{{ $totalStudents }}</span>
            <span class="text-xs text-blue-100 font-medium">Total Students</span>
        </div>
        <div class="bg-emerald-600 rounded-xl p-4 text-white flex flex-col gap-1">
            <span class="text-2xl font-bold">{{ $totalTeachers }}</span>
            <span class="text-xs text-emerald-100 font-medium">Total Teachers</span>
        </div>
        <div class="bg-purple-600 rounded-xl p-4 text-white flex flex-col gap-1">
            <span class="text-2xl font-bold">{{ $totalClasses }}</span>
            <span class="text-xs text-purple-100 font-medium">Classes</span>
        </div>
        <div class="bg-amber-500 rounded-xl p-4 text-white flex flex-col gap-1">
            <span class="text-2xl font-bold">{{ $studentsWithResults }}</span>
            <span class="text-xs text-amber-100 font-medium">Results Entered</span>
        </div>
        <div class="bg-red-500 rounded-xl p-4 text-white flex flex-col gap-1">
            <span class="text-2xl font-bold">{{ $pendingStudents }}</span>
            <span class="text-xs text-red-100 font-medium">Pending Results</span>
        </div>
    </div>

    @if (Auth::user()->status == 'Admin' || Auth::user()->status == 'Teachers')
    <!-- Quick Actions: Students -->
    <div>
        <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Students</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
            <a href="/students" class="flex flex-col items-center gap-2.5 p-5 bg-white rounded-xl border border-gray-100 hover:border-blue-200 hover:shadow-md transition-all group">
                <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                    <svg class="w-6 h-6 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <span class="text-xs font-semibold text-gray-700 text-center">All Students</span>
            </a>

            <a href="/addstudent" class="flex flex-col items-center gap-2.5 p-5 bg-white rounded-xl border border-gray-100 hover:border-emerald-200 hover:shadow-md transition-all group">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
                    <svg class="w-6 h-6 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/>
                        <line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/>
                    </svg>
                </div>
                <span class="text-xs font-semibold text-gray-700 text-center">Add Student</span>
            </a>

            <a href="/uploadstudents" class="flex flex-col items-center gap-2.5 p-5 bg-white rounded-xl border border-gray-100 hover:border-violet-200 hover:shadow-md transition-all group">
                <div class="w-11 h-11 rounded-xl bg-violet-50 flex items-center justify-center group-hover:bg-violet-100 transition-colors">
                    <svg class="w-6 h-6 text-violet-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>
                    </svg>
                </div>
                <span class="text-xs font-semibold text-gray-700 text-center">Upload via Excel</span>
            </a>

            <a href="/broadsheet" class="flex flex-col items-center gap-2.5 p-5 bg-white rounded-xl border border-gray-100 hover:border-orange-200 hover:shadow-md transition-all group">
                <div class="w-11 h-11 rounded-xl bg-orange-50 flex items-center justify-center group-hover:bg-orange-100 transition-colors">
                    <svg class="w-6 h-6 text-orange-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                        <line x1="3" y1="9" x2="21" y2="9"/><line x1="3" y1="15" x2="21" y2="15"/>
                        <line x1="9" y1="3" x2="9" y2="21"/><line x1="15" y1="3" x2="15" y2="21"/>
                    </svg>
                </div>
                <span class="text-xs font-semibold text-gray-700 text-center">View Broadsheet</span>
            </a>

            <a href="/studentassessment" class="flex flex-col items-center gap-2.5 p-5 bg-white rounded-xl border border-gray-100 hover:border-teal-200 hover:shadow-md transition-all group">
                <div class="w-11 h-11 rounded-xl bg-teal-50 flex items-center justify-center group-hover:bg-teal-100 transition-colors">
                    <svg class="w-6 h-6 text-teal-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                    </svg>
                </div>
                <span class="text-xs font-semibold text-gray-700 text-center">Enter Assessment</span>
            </a>
        </div>
    </div>
    @endif

    {{-- Feature 8: Dashboard Charts + Feature 7: Upcoming Events --}}
    @if(Auth::user()->status == 'Admin' && $chartData->isNotEmpty())
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        {{-- Class averages chart --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Class Averages — {{ $currentSession }}</h2>
            <div style="height:220px"><canvas id="classAvgChart"></canvas></div>
        </div>
        {{-- Upcoming events --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Upcoming Events</h2>
            @if($upcomingEvents->isEmpty())
            <p class="text-xs text-gray-400">No upcoming events in the next 30 days. <a href="{{ route('calendar') }}" class="text-blue-500 hover:underline">Add events</a>.</p>
            @else
            <div class="space-y-2">
                @foreach($upcomingEvents as $ev)
                @php
                $evColors = ['holiday'=>'bg-red-100 text-red-700','exam'=>'bg-purple-100 text-purple-700','event'=>'bg-blue-100 text-blue-700','term_start'=>'bg-emerald-100 text-emerald-700','term_end'=>'bg-amber-100 text-amber-700'];
                $evC = $evColors[$ev->type] ?? 'bg-gray-100 text-gray-700';
                @endphp
                <div class="flex items-start gap-2.5">
                    <div class="shrink-0 text-center w-10">
                        <div class="text-sm font-bold text-gray-700">{{ \Carbon\Carbon::parse($ev->start_date)->format('d') }}</div>
                        <div class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($ev->start_date)->format('M') }}</div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-gray-700 truncate">{{ $ev->title }}</p>
                        <span class="text-xs px-1.5 py-0.5 rounded-full {{ $evC }} font-medium">{{ ucfirst(str_replace('_',' ',$ev->type)) }}</span>
                    </div>
                </div>
                @endforeach
                <a href="{{ route('calendar') }}" class="text-xs text-blue-500 hover:underline block pt-1">View all events →</a>
            </div>
            @endif
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
    new Chart(document.getElementById('classAvgChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartData->pluck('class')) !!},
            datasets: [{
                label: 'Average Score',
                data: {!! json_encode($chartData->pluck('avg')) !!},
                backgroundColor: {!! json_encode($chartData->map(fn($c) => $c['avg'] >= 60 ? '#3b82f6' : ($c['avg'] >= 40 ? '#f59e0b' : '#ef4444'))->values()) !!},
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, max: 100, ticks: { font: { size: 10 } }, grid: { color: '#f1f5f9' } },
                x: { ticks: { font: { size: 9 }, maxRotation: 45 }, grid: { display: false } }
            }
        }
    });
    </script>
    @endif

    <!-- Per-class breakdown -->
    @if(Auth::user()->status == 'Admin' && $classBreakdown->isNotEmpty())
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-gray-900">Class Breakdown — {{ $currentTerm }} Term, {{ $currentSession }}</h2>
            <span class="text-xs text-gray-400">{{ $totalStudents }} students total</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Class</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Students</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Results Entered</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Pending</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Progress</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($classBreakdown as $cls)
                    @php $pct = $cls->student_count > 0 ? round(($cls->with_results / $cls->student_count) * 100) : 0; @endphp
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $cls->name }}</td>
                        <td class="px-4 py-3 text-center text-gray-600">{{ $cls->student_count }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="text-emerald-600 font-semibold">{{ $cls->with_results }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($cls->pending > 0)
                                <span class="text-red-500 font-semibold">{{ $cls->pending }}</span>
                            @else
                                <span class="text-emerald-500">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="flex-1 bg-gray-100 rounded-full h-1.5">
                                    <div class="h-1.5 rounded-full {{ $pct == 100 ? 'bg-emerald-500' : ($pct >= 50 ? 'bg-blue-500' : 'bg-amber-400') }}"
                                         style="width: {{ $pct }}%"></div>
                                </div>
                                <span class="text-xs text-gray-500 w-8 text-right">{{ $pct }}%</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('students.class', $cls->id) }}" class="text-xs text-blue-600 hover:underline">Students</a>
                            <span class="text-gray-300 mx-1">|</span>
                            <a href="{{ route('broadsheet_class', $cls->id) }}" class="text-xs text-blue-600 hover:underline">Broadsheet</a>
                            <span class="text-gray-300 mx-1">|</span>
                            <a href="{{ route('broadsheet.export', $cls->id) }}" class="text-xs text-emerald-600 hover:underline">Excel</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @if (Auth::user()->status == 'Admin')
    <!-- Quick Actions: Administration -->
    <div>
        <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Administration</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
            <a href="/classes" class="flex flex-col items-center gap-2.5 p-5 bg-white rounded-xl border border-gray-100 hover:border-blue-200 hover:shadow-md transition-all group">
                <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                    <svg class="w-6 h-6 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                    </svg>
                </div>
                <span class="text-xs font-semibold text-gray-700 text-center">Manage Classes</span>
            </a>

            <a href="/subjects" class="flex flex-col items-center gap-2.5 p-5 bg-white rounded-xl border border-gray-100 hover:border-indigo-200 hover:shadow-md transition-all group">
                <div class="w-11 h-11 rounded-xl bg-indigo-50 flex items-center justify-center group-hover:bg-indigo-100 transition-colors">
                    <svg class="w-6 h-6 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                    </svg>
                </div>
                <span class="text-xs font-semibold text-gray-700 text-center">Manage Subjects</span>
            </a>

            <a href="/teachers" class="flex flex-col items-center gap-2.5 p-5 bg-white rounded-xl border border-gray-100 hover:border-cyan-200 hover:shadow-md transition-all group">
                <div class="w-11 h-11 rounded-xl bg-cyan-50 flex items-center justify-center group-hover:bg-cyan-100 transition-colors">
                    <svg class="w-6 h-6 text-cyan-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                    </svg>
                </div>
                <span class="text-xs font-semibold text-gray-700 text-center">Manage Teachers</span>
            </a>

            <a href="/users" class="flex flex-col items-center gap-2.5 p-5 bg-white rounded-xl border border-gray-100 hover:border-rose-200 hover:shadow-md transition-all group">
                <div class="w-11 h-11 rounded-xl bg-rose-50 flex items-center justify-center group-hover:bg-rose-100 transition-colors">
                    <svg class="w-6 h-6 text-rose-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <span class="text-xs font-semibold text-gray-700 text-center">Manage Users</span>
            </a>

            <a href="/division" class="flex flex-col items-center gap-2.5 p-5 bg-white rounded-xl border border-gray-100 hover:border-amber-200 hover:shadow-md transition-all group">
                <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center group-hover:bg-amber-100 transition-colors">
                    <svg class="w-6 h-6 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/>
                        <line x1="8" y1="18" x2="21" y2="18"/>
                        <line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/>
                        <line x1="3" y1="18" x2="3.01" y2="18"/>
                    </svg>
                </div>
                <span class="text-xs font-semibold text-gray-700 text-center">Manage Division</span>
            </a>

            <a href="/houses" class="flex flex-col items-center gap-2.5 p-5 bg-white rounded-xl border border-gray-100 hover:border-lime-200 hover:shadow-md transition-all group">
                <div class="w-11 h-11 rounded-xl bg-lime-50 flex items-center justify-center group-hover:bg-lime-100 transition-colors">
                    <svg class="w-6 h-6 text-lime-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                </div>
                <span class="text-xs font-semibold text-gray-700 text-center">Manage House</span>
            </a>

            <a href="/principalcomments" class="flex flex-col items-center gap-2.5 p-5 bg-white rounded-xl border border-gray-100 hover:border-purple-200 hover:shadow-md transition-all group">
                <div class="w-11 h-11 rounded-xl bg-purple-50 flex items-center justify-center group-hover:bg-purple-100 transition-colors">
                    <svg class="w-6 h-6 text-purple-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                    </svg>
                </div>
                <span class="text-xs font-semibold text-gray-700 text-center">Commandant Comments</span>
            </a>

            <a href="{{ route('result.analysis') }}" class="flex flex-col items-center gap-2.5 p-5 bg-white rounded-xl border border-gray-100 hover:border-blue-200 hover:shadow-md transition-all group">
                <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                    <svg class="w-6 h-6 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                    </svg>
                </div>
                <span class="text-xs font-semibold text-gray-700 text-center">Result Analysis</span>
            </a>

            <a href="{{ route('cumulative.analysis') }}" class="flex flex-col items-center gap-2.5 p-5 bg-white rounded-xl border border-gray-100 hover:border-emerald-200 hover:shadow-md transition-all group">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
                    <svg class="w-6 h-6 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <span class="text-xs font-semibold text-gray-700 text-center">Annual Analysis</span>
            </a>
        </div>
    </div>
    @endif

</div>

@include('dashboard.footer')
