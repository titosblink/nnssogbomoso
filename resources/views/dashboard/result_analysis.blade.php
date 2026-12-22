@include('dashboard.header')
@include('dashboard.sidebar')
@include('dashboard.topbar')

<div>

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Result Analysis</h1>
            <p class="text-xs text-gray-500 mt-0.5">
                {{ $currentTerm }} Term &middot; {{ $session }} Session
            </p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <form method="GET" action="{{ route('result.analysis') }}" class="flex items-center gap-2" id="filter-form">
                <label class="text-sm text-gray-600 font-medium">Session:</label>
                <select name="session" onchange="this.form.submit()"
                    class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    @foreach($allSessions as $sess)
                    <option value="{{ $sess }}" {{ $sess == $session ? 'selected' : '' }}>{{ $sess }}</option>
                    @endforeach
                </select>
                <label class="text-sm text-gray-600 font-medium ml-2">Term:</label>
                <select name="term" onchange="this.form.submit()"
                    class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    <option value="1ST" {{ $currentTerm == '1ST' ? 'selected' : '' }}>1st Term</option>
                    <option value="2ND" {{ $currentTerm == '2ND' ? 'selected' : '' }}>2nd Term</option>
                    <option value="3RD" {{ $currentTerm == '3RD' ? 'selected' : '' }}>3rd Term</option>
                </select>
            </form>
            <a href="{{ route('result.analysis.export', ['session' => $session, 'term' => $currentTerm]) }}"
                target="_blank"
                class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-4 py-1.5 rounded-lg shadow-sm transition-colors">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                </svg>
                Export All PDF
            </a>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="flex gap-3 mb-4">
        <div class="flex-1 bg-blue-600 rounded-xl px-4 py-3 text-white shadow-sm flex items-center gap-3 min-w-0">
            <div class="text-2xl font-bold shrink-0">{{ $totalClasses }}</div>
            <div class="text-xs text-blue-100 leading-tight">Classes<br>Analysed</div>
        </div>
        <div class="flex-1 bg-emerald-600 rounded-xl px-4 py-3 text-white shadow-sm flex items-center gap-3 min-w-0">
            <div class="text-2xl font-bold shrink-0">{{ $totalStudents }}</div>
            <div class="text-xs text-emerald-100 leading-tight">Students<br>Analysed</div>
        </div>
        <div class="flex-1 bg-violet-600 rounded-xl px-4 py-3 text-white shadow-sm flex items-center gap-3 min-w-0">
            <div class="text-2xl font-bold shrink-0">{{ $overallAvg }}</div>
            <div class="text-xs text-violet-100 leading-tight">School<br>Average</div>
        </div>
        <div class="flex-1 bg-amber-500 rounded-xl px-4 py-3 text-white shadow-sm flex items-center gap-3 min-w-0">
            <div class="text-2xl font-bold shrink-0">{{ $overallPassRate }}%</div>
            <div class="text-xs text-amber-100 leading-tight">Subject<br>Pass Rate</div>
        </div>
    </div>

    @if(empty($classData))
    <div class="bg-white rounded-xl border border-gray-200 p-16 text-center">
        <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
        </svg>
        <p class="text-gray-500 font-medium">No assessment data for <strong>{{ $session }}</strong>.</p>
    </div>
    @else

    {{-- ============================================================ --}}
    {{-- Split-pane layout                                             --}}
    {{-- ============================================================ --}}
    <div class="flex gap-3" style="height: calc(100vh - 280px); min-height: 400px;">

        {{-- LEFT: Class list --}}
        <div class="w-48 shrink-0 bg-white rounded-xl border border-gray-200 shadow-sm flex flex-col overflow-hidden">
            <div class="px-3 py-2.5 border-b border-gray-100 shrink-0">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wide">Classes</p>
            </div>
            <div class="overflow-y-auto flex-1 py-1.5">
                {{-- Overview button --}}
                <button onclick="showPanel('overview')"
                    id="btn-overview"
                    class="nav-btn w-full text-left px-3 py-2.5 rounded-lg mx-1.5 my-0.5 text-sm font-semibold text-white bg-blue-600 transition-colors"
                    style="width: calc(100% - 12px)">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                            <rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/>
                        </svg>
                        <span class="truncate">Overview</span>
                    </div>
                </button>

                {{-- Combined year-group buttons --}}
                @if(!empty($groupData))
                <div class="px-3 pt-2.5 pb-1">
                    <p class="text-xs font-bold text-indigo-500 uppercase tracking-wide">Combined</p>
                </div>
                @foreach($groupData as $gd)
                <button onclick="showPanel('grp-{{ $gd['slug'] }}')"
                    id="btn-grp-{{ $gd['slug'] }}"
                    class="nav-btn w-full text-left px-3 py-2 rounded-lg mx-1.5 my-0.5 hover:bg-gray-100 transition-colors"
                    style="width: calc(100% - 12px)">
                    <div class="flex items-center justify-between gap-1">
                        <span class="text-sm font-semibold text-indigo-700 truncate">{{ $gd['group'] }}</span>
                        <span class="text-xs font-bold shrink-0 px-1.5 py-0.5 rounded {{ $gd['isJSS'] ? 'bg-blue-100 text-blue-700' : 'bg-violet-100 text-violet-700' }}">
                            {{ $gd['overallPassPct'] }}%
                        </span>
                    </div>
                    <div class="text-xs text-gray-400 mt-0.5">{{ $gd['studentCount'] }} students &middot; {{ count($gd['classes']) }} arms</div>
                </button>
                @endforeach
                <div class="px-3 pt-2.5 pb-1 border-t border-gray-100 mt-1">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">By Class</p>
                </div>
                @endif

                {{-- Class buttons --}}
                @foreach($classData as $cd)
                <button onclick="showPanel('{{ $cd['slug'] }}')"
                    id="btn-{{ $cd['slug'] }}"
                    class="nav-btn w-full text-left px-3 py-2 rounded-lg mx-1.5 my-0.5 hover:bg-gray-100 transition-colors"
                    style="width: calc(100% - 12px)">
                    <div class="flex items-center justify-between gap-1">
                        <span class="text-sm font-medium text-gray-700 truncate">{{ $cd['class'] }}</span>
                        <span class="text-xs font-bold shrink-0 px-1.5 py-0.5 rounded
                            {{ $cd['classAvg'] >= 60 ? 'bg-blue-100 text-blue-700' : ($cd['classAvg'] >= 40 ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-600') }}">
                            {{ $cd['classAvg'] }}
                        </span>
                    </div>
                    <div class="text-xs text-gray-400 mt-0.5">{{ $cd['studentCount'] }} students &middot; {{ $cd['passRate'] }}% pass</div>
                </button>
                @endforeach
            </div>
        </div>

        {{-- RIGHT: Detail panels --}}
        <div class="flex-1 overflow-y-auto rounded-xl">

            {{-- ================================================ --}}
            {{-- OVERVIEW PANEL                                     --}}
            {{-- ================================================ --}}
            <div id="panel-overview" class="space-y-4">

                {{-- Bar chart --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                        <h2 class="text-sm font-bold text-gray-800">Class Averages — {{ $session }}</h2>
                        <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full">Pass 40 &nbsp;|&nbsp; Credit 50</span>
                    </div>
                    <div class="px-5 py-4 space-y-2.5">
                        @php $maxAvg = collect($classData)->max('classAvg'); @endphp
                        @foreach($classData as $cd)
                        <div class="flex items-center gap-3">
                            <button onclick="showPanel('{{ $cd['slug'] }}')"
                                class="text-xs font-semibold text-blue-600 hover:underline w-24 text-right shrink-0 truncate">
                                {{ $cd['class'] }}
                            </button>
                            <div class="flex-1 relative h-6 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full {{ $cd['classAvg'] >= 60 ? 'bg-blue-500' : ($cd['classAvg'] >= 40 ? 'bg-amber-400' : 'bg-red-400') }}"
                                     style="width: {{ $maxAvg > 0 ? ($cd['classAvg'] / 100 * 100) : 0 }}%"></div>
                                <span class="absolute inset-y-0 right-2 flex items-center text-xs font-bold text-gray-700">
                                    {{ $cd['classAvg'] }}
                                </span>
                            </div>
                            <span class="text-xs text-gray-400 w-16 shrink-0">{{ $cd['studentCount'] }} stdts</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Comparison table --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-5 py-3 border-b border-gray-100">
                        <h2 class="text-sm font-bold text-gray-800">All-Classes Summary</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase tracking-wide">
                                    <th class="text-left px-5 py-3 font-semibold text-gray-500">Class</th>
                                    <th class="text-center px-4 py-3 font-semibold text-gray-500">Students</th>
                                    <th class="text-center px-4 py-3 font-semibold text-gray-500">Class Avg</th>
                                    <th class="text-center px-4 py-3 font-semibold text-gray-500">Pass Rate</th>
                                    <th class="text-center px-4 py-3 font-semibold text-gray-500">Passed All</th>
                                    <th class="text-left px-4 py-3 font-semibold text-gray-500">Top Student</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($classData as $cd)
                                <tr class="hover:bg-blue-50/40 transition-colors">
                                    <td class="px-5 py-2.5">
                                        <button onclick="showPanel('{{ $cd['slug'] }}')"
                                            class="font-semibold text-blue-700 hover:underline text-left">
                                            {{ $cd['class'] }}
                                        </button>
                                    </td>
                                    <td class="text-center px-4 py-2.5 text-gray-700">{{ $cd['studentCount'] }}</td>
                                    <td class="text-center px-4 py-2.5">
                                        <span class="inline-block px-2 py-0.5 rounded-full text-xs font-bold
                                            {{ $cd['classAvg'] >= 60 ? 'bg-blue-100 text-blue-700' : ($cd['classAvg'] >= 50 ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-600') }}">
                                            {{ $cd['classAvg'] }}
                                        </span>
                                    </td>
                                    <td class="text-center px-4 py-2.5 font-semibold
                                        {{ $cd['passRate'] >= 80 ? 'text-emerald-600' : ($cd['passRate'] >= 60 ? 'text-amber-600' : 'text-red-500') }}">
                                        {{ $cd['passRate'] }}%
                                    </td>
                                    <td class="text-center px-4 py-2.5 text-gray-700">
                                        {{ $cd['passedAll'] }}<span class="text-gray-400"> / {{ $cd['studentCount'] }}</span>
                                    </td>
                                    <td class="px-4 py-2.5">
                                        @if(!empty($cd['top3']))
                                        <span class="font-medium text-gray-800">{{ $cd['top3'][0]['name'] }}</span>
                                        <span class="text-gray-400 text-xs ml-1">({{ $cd['top3'][0]['average'] }})</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>{{-- /overview panel --}}

            {{-- ================================================ --}}
            {{-- PER-CLASS PANELS                                   --}}
            {{-- ================================================ --}}
            @foreach($classData as $cd)
            <div id="panel-{{ $cd['slug'] }}" class="hidden space-y-3">

                {{-- Class header --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm px-5 py-3 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-gray-800">{{ $cd['class'] }} &mdash; {{ $session }} Session</h2>
                        <p class="text-xs text-gray-500 mt-0.5">
                            {{ $cd['studentCount'] }} students &nbsp;&middot;&nbsp;
                            Average: <strong>{{ $cd['classAvg'] }}</strong> &nbsp;&middot;&nbsp;
                            Pass rate: <strong>{{ $cd['passRate'] }}%</strong> &nbsp;&middot;&nbsp;
                            Passed all subjects: <strong>{{ $cd['passedAll'] }}</strong>
                        </p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="text-xs px-2.5 py-1 rounded-full font-semibold
                            {{ $cd['isJSS'] ? 'bg-blue-100 text-blue-700' : 'bg-violet-100 text-violet-700' }}">
                            {{ $cd['isJSS'] ? 'Junior' : 'Senior' }}
                        </span>
                        <a href="{{ route('result.analysis.export', ['session' => $session, 'term' => $currentTerm, 'class' => $cd['class']]) }}"
                            target="_blank"
                            class="inline-flex items-center gap-1.5 bg-slate-600 hover:bg-slate-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                            </svg>
                            Full PDF
                        </a>
                        <a href="{{ route('result.analysis.comprehensive.export', ['session' => $session, 'term' => $currentTerm, 'class' => $cd['class']]) }}"
                            target="_blank"
                            class="inline-flex items-center gap-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Analysis PDF
                        </a>
                    </div>
                </div>

                {{-- Summary strip --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    {{-- Row 1: 4 stats --}}
                    <div class="flex divide-x divide-gray-100 border-b border-gray-100">
                        <div class="flex-1 px-4 py-3 text-center">
                            <div class="text-xl font-bold text-blue-600">{{ $cd['studentCount'] }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">Students</div>
                        </div>
                        <div class="flex-1 px-4 py-3 text-center">
                            <div class="text-xl font-bold text-violet-600">{{ $cd['classAvg'] }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">Class Avg</div>
                        </div>
                        <div class="flex-1 px-4 py-3 text-center">
                            <div class="text-xl font-bold {{ $cd['passRate'] >= 80 ? 'text-emerald-600' : ($cd['passRate'] >= 60 ? 'text-amber-500' : 'text-red-500') }}">
                                {{ $cd['passRate'] }}%
                            </div>
                            <div class="text-xs text-gray-500 mt-0.5">Pass Rate</div>
                        </div>
                        <div class="flex-1 px-4 py-3 text-center">
                            <div class="text-xl font-bold text-teal-600">{{ $cd['passedAll'] }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">Passed All</div>
                        </div>
                    </div>
                    {{-- Row 2: Most Improved --}}
                    <div class="px-4 py-2.5 text-center">
                        @if($cd['mostImproved'])
                        <span class="text-sm font-bold text-emerald-600">▲ {{ $cd['mostImproved']['name'] }}</span>
                        <span class="text-xs text-gray-500 ml-2">Most Improved
                            ({{ $cd['mostImproved']['change'] > 0 ? '+' : '' }}{{ $cd['mostImproved']['change'] }})</span>
                        @else
                        <span class="text-sm text-gray-400">— No improvement data available</span>
                        @endif
                    </div>
                </div>

                {{-- Top students --}}
                @if(!empty($cd['top3']))
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm px-5 py-3">
                    <p class="text-xs font-bold text-blue-700 uppercase tracking-wide mb-2">Top Students</p>
                    <div class="space-y-2">
                        @foreach($cd['top3'] as $i => $top)
                        <div class="flex items-center gap-3">
                            @if($i === 0)
                            <span class="w-6 h-6 rounded-full bg-amber-400 text-white text-xs flex items-center justify-center font-bold shrink-0">1</span>
                            @elseif($i === 1)
                            <span class="w-6 h-6 rounded-full bg-slate-400 text-white text-xs flex items-center justify-center font-bold shrink-0">2</span>
                            @else
                            <span class="w-6 h-6 rounded-full bg-orange-400 text-white text-xs flex items-center justify-center font-bold shrink-0">3</span>
                            @endif
                            <span class="text-sm font-medium text-gray-800 flex-1">{{ $top['name'] }}</span>
                            <span class="text-xs font-bold text-gray-500">{{ $top['average'] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Tabs + content --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">

                    {{-- Tab bar --}}
                    <div class="flex border-b border-gray-200 bg-gray-50 px-4 pt-2 gap-1">
                        <button onclick="switchTab('{{ $cd['slug'] }}', 'students')"
                            id="tab-students-{{ $cd['slug'] }}"
                            class="px-4 py-2 text-sm font-medium rounded-t-lg border-b-2 border-blue-600 text-blue-600 bg-white -mb-px">
                            Students ({{ $cd['studentCount'] }})
                        </button>
                        <button onclick="switchTab('{{ $cd['slug'] }}', 'subjects')"
                            id="tab-subjects-{{ $cd['slug'] }}"
                            class="px-4 py-2 text-sm font-medium rounded-t-lg border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:bg-white/60 transition-colors">
                            Subjects ({{ count($cd['subjects']) }})
                        </button>
                        <button onclick="switchTab('{{ $cd['slug'] }}', 'spread')"
                            id="tab-spread-{{ $cd['slug'] }}"
                            class="px-4 py-2 text-sm font-medium rounded-t-lg border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:bg-white/60 transition-colors">
                            Score Spread
                        </button>
                        <button onclick="switchTab('{{ $cd['slug'] }}', 'charts')"
                            id="tab-charts-{{ $cd['slug'] }}"
                            class="px-4 py-2 text-sm font-medium rounded-t-lg border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:bg-white/60 transition-colors">
                            Charts
                        </button>
                        <button onclick="switchTab('{{ $cd['slug'] }}', 'comprehensive')"
                            id="tab-comprehensive-{{ $cd['slug'] }}"
                            class="px-4 py-2 text-sm font-medium rounded-t-lg border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:bg-white/60 transition-colors">
                            Comprehensive
                        </button>
                    </div>

                    {{-- Students tab --}}
                    <div id="tabpanel-students-{{ $cd['slug'] }}" class="overflow-x-auto">
                        <table class="w-full text-xs whitespace-nowrap">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200 text-gray-500 uppercase tracking-wide">
                                    <th class="text-center px-3 py-2.5 font-semibold w-8">#</th>
                                    <th class="text-left px-4 py-2.5 font-semibold">Student Name</th>
                                    <th class="text-center px-3 py-2.5 font-semibold">Subjs</th>
                                    <th class="text-center px-3 py-2.5 font-semibold">Average</th>
                                    <th class="text-center px-3 py-2.5 font-semibold">Passed</th>
                                    <th class="text-center px-3 py-2.5 font-semibold">Failed</th>
                                    <th class="text-center px-3 py-2.5 font-semibold">1st Term</th>
                                    <th class="text-center px-3 py-2.5 font-semibold">2nd Term</th>
                                    <th class="text-center px-3 py-2.5 font-semibold">3rd Term</th>
                                    <th class="text-center px-3 py-2.5 font-semibold">Change</th>
                                    <th class="text-left px-3 py-2.5 font-semibold">Best Subject</th>
                                    <th class="text-left px-3 py-2.5 font-semibold">Weakest Subject</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($cd['students'] as $i => $stu)
                                <tr class="hover:bg-blue-50/30 transition-colors">
                                    <td class="text-center px-3 py-2 text-gray-400">{{ $i + 1 }}</td>
                                    <td class="px-4 py-2 font-medium text-gray-800">
                                        <a href="{{ route('viewstudent', $stu['id']) }}" class="hover:text-blue-600 hover:underline">
                                            {{ $stu['name'] }}
                                        </a>
                                    </td>
                                    <td class="text-center px-3 py-2 text-gray-600">{{ $stu['subjects'] }}</td>
                                    <td class="text-center px-3 py-2">
                                        <span class="font-bold {{ $stu['average'] >= 60 ? 'text-blue-700' : ($stu['average'] >= 40 ? 'text-amber-600' : 'text-red-600') }}">
                                            {{ $stu['average'] }}
                                        </span>
                                    </td>
                                    <td class="text-center px-3 py-2 text-emerald-600 font-semibold">{{ $stu['passed'] }}</td>
                                    <td class="text-center px-3 py-2 {{ $stu['failed'] > 0 ? 'text-red-500 font-semibold' : 'text-gray-300' }}">
                                        {{ $stu['failed'] > 0 ? $stu['failed'] : '—' }}
                                    </td>
                                    <td class="text-center px-3 py-2 text-gray-500">{{ $stu['t1'] > 0 ? $stu['t1'] : '—' }}</td>
                                    <td class="text-center px-3 py-2 text-gray-500">{{ $stu['t2'] > 0 ? $stu['t2'] : '—' }}</td>
                                    <td class="text-center px-3 py-2 text-gray-700 font-medium">{{ $stu['t3'] > 0 ? $stu['t3'] : '—' }}</td>
                                    <td class="text-center px-3 py-2 font-semibold">
                                        @if($stu['change'] !== null)
                                        <span class="{{ $stu['change'] > 0 ? 'text-emerald-600' : ($stu['change'] < 0 ? 'text-red-500' : 'text-gray-400') }}">
                                            {{ $stu['change'] > 0 ? '▲' : ($stu['change'] < 0 ? '▼' : '—') }}
                                            {{ $stu['change'] != 0 ? abs($stu['change']) : '' }}
                                        </span>
                                        @else
                                        <span class="text-gray-300">—</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 text-blue-600 max-w-28 truncate">{{ $stu['best'] }}</td>
                                    <td class="px-3 py-2 text-red-500 max-w-28 truncate">{{ $stu['weakest'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Subjects tab --}}
                    <div id="tabpanel-subjects-{{ $cd['slug'] }}" class="hidden">
                        <div class="px-5 py-2 bg-gray-50 border-b border-gray-100 text-xs text-gray-500">
                            @if($cd['isJSS'])
                                <span class="text-blue-600 font-semibold">A ≥70</span> &nbsp;
                                <span class="text-green-600 font-semibold">B 60–69</span> &nbsp;
                                <span class="text-teal-600 font-semibold">C 50–59</span> &nbsp;
                                <span class="text-amber-600 font-semibold">P 40–49</span> &nbsp;
                                <span class="text-red-500 font-semibold">F &lt;40</span>
                            @else
                                <span class="text-blue-600 font-semibold">A ≥75</span> &nbsp;
                                <span class="text-green-600 font-semibold">B 65–74</span> &nbsp;
                                <span class="text-teal-600 font-semibold">C 50–64</span> &nbsp;
                                <span class="text-amber-600 font-semibold">P 40–49</span> &nbsp;
                                <span class="text-red-500 font-semibold">F &lt;40</span>
                            @endif
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-xs whitespace-nowrap">
                                <thead>
                                    <tr class="bg-gray-50 border-b border-gray-200 text-gray-500 uppercase tracking-wide">
                                        <th class="text-left px-4 py-2.5 font-semibold">Subject</th>
                                        <th class="text-center px-3 py-2.5 font-semibold">Students</th>
                                        <th class="text-center px-3 py-2.5 font-semibold">Average</th>
                                        <th class="text-left px-3 py-2.5 font-semibold">Highest</th>
                                        <th class="text-left px-3 py-2.5 font-semibold">Lowest</th>
                                        <th class="text-center px-3 py-2.5 font-semibold">Pass Rate</th>
                                        <th class="text-center px-3 py-2.5 font-semibold text-blue-600">A</th>
                                        <th class="text-center px-3 py-2.5 font-semibold text-green-600">B</th>
                                        <th class="text-center px-3 py-2.5 font-semibold text-teal-600">C</th>
                                        <th class="text-center px-3 py-2.5 font-semibold text-amber-600">P</th>
                                        <th class="text-center px-3 py-2.5 font-semibold text-red-500">F</th>
                                        <th class="text-center px-3 py-2.5 font-semibold">1st Term</th>
                                        <th class="text-center px-3 py-2.5 font-semibold">2nd Term</th>
                                        <th class="text-center px-3 py-2.5 font-semibold">3rd Term</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($cd['subjects'] as $subj)
                                    @php $tot = $subj['students']; @endphp
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-4 py-2 font-semibold text-gray-800">{{ $subj['subject'] }}</td>
                                        <td class="text-center px-3 py-2 text-gray-600">{{ $subj['students'] }}</td>
                                        <td class="text-center px-3 py-2">
                                            <span class="font-bold {{ $subj['average'] >= 60 ? 'text-blue-700' : ($subj['average'] >= 40 ? 'text-amber-600' : 'text-red-600') }}">
                                                {{ $subj['average'] }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-2 text-emerald-700">
                                            <span class="font-semibold">{{ $subj['highest'] }}</span>
                                            <span class="text-gray-400 ml-1">{{ $subj['highName'] }}</span>
                                        </td>
                                        <td class="px-3 py-2 text-red-500">
                                            <span class="font-semibold">{{ $subj['lowest'] }}</span>
                                            <span class="text-gray-400 ml-1">{{ $subj['lowName'] }}</span>
                                        </td>
                                        <td class="text-center px-3 py-2 font-bold {{ $subj['passRate'] >= 80 ? 'text-emerald-600' : ($subj['passRate'] >= 60 ? 'text-amber-500' : 'text-red-500') }}">
                                            {{ $subj['passRate'] }}%
                                        </td>
                                        <td class="text-center px-3 py-2 text-blue-600 font-semibold">{{ $subj['A'] }}</td>
                                        <td class="text-center px-3 py-2 text-green-600 font-semibold">{{ $subj['B'] }}</td>
                                        <td class="text-center px-3 py-2 text-teal-600 font-semibold">{{ $subj['C'] }}</td>
                                        <td class="text-center px-3 py-2 text-amber-600 font-semibold">{{ $subj['P'] }}</td>
                                        <td class="text-center px-3 py-2 text-red-500 font-semibold">{{ $subj['F'] }}</td>
                                        <td class="text-center px-3 py-2 text-gray-500">{{ $subj['t1'] > 0 ? $subj['t1'] : '—' }}</td>
                                        <td class="text-center px-3 py-2 text-gray-500">{{ $subj['t2'] > 0 ? $subj['t2'] : '—' }}</td>
                                        <td class="text-center px-3 py-2 text-gray-700 font-semibold">{{ $subj['t3'] > 0 ? $subj['t3'] : '—' }}</td>
                                    </tr>
                                    {{-- Grade distribution mini-bar --}}
                                    <tr class="bg-gray-50/60">
                                        <td colspan="6" class="px-4 pb-2 pt-0.5">
                                            @php
                                                $pA = $tot > 0 ? $subj['A'] / $tot * 100 : 0;
                                                $pB = $tot > 0 ? $subj['B'] / $tot * 100 : 0;
                                                $pC = $tot > 0 ? $subj['C'] / $tot * 100 : 0;
                                                $pP = $tot > 0 ? $subj['P'] / $tot * 100 : 0;
                                                $pF = $tot > 0 ? $subj['F'] / $tot * 100 : 0;
                                            @endphp
                                            <div class="flex h-1.5 rounded-full overflow-hidden w-48">
                                                @if($pA > 0)<div style="width:{{ $pA }}%" class="bg-blue-500"></div>@endif
                                                @if($pB > 0)<div style="width:{{ $pB }}%" class="bg-green-500"></div>@endif
                                                @if($pC > 0)<div style="width:{{ $pC }}%" class="bg-teal-400"></div>@endif
                                                @if($pP > 0)<div style="width:{{ $pP }}%" class="bg-amber-400"></div>@endif
                                                @if($pF > 0)<div style="width:{{ $pF }}%" class="bg-red-400"></div>@endif
                                            </div>
                                        </td>
                                        <td colspan="8"></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Score spread tab --}}
                    <div id="tabpanel-spread-{{ $cd['slug'] }}" class="hidden p-6">
                        <h3 class="text-sm font-semibold text-gray-700 mb-4">Spread of Student Averages</h3>
                        @php $maxSpread = max(array_values($cd['spread'])); @endphp
                        <div class="space-y-2.5 max-w-sm">
                            @foreach($cd['spread'] as $label => $count)
                            <div class="flex items-center gap-3">
                                <span class="text-xs font-medium text-gray-500 w-14 text-right shrink-0">{{ $label }}</span>
                                <div class="flex-1 bg-gray-100 rounded-full h-7 relative overflow-hidden">
                                    @if($count > 0 && $maxSpread > 0)
                                    <div class="h-full rounded-full {{ $label === '<40' ? 'bg-red-400' : ($label === '80+' ? 'bg-blue-500' : 'bg-indigo-400') }}"
                                         style="width: {{ ($count / $maxSpread) * 100 }}%"></div>
                                    @endif
                                    <span class="absolute inset-y-0 left-3 flex items-center text-xs font-bold text-gray-700">
                                        {{ $count > 0 ? $count . ' student' . ($count > 1 ? 's' : '') : '—' }}
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <p class="text-xs text-gray-400 mt-4">Based on each student's current-term average across all subjects.</p>
                    </div>

                    {{-- Charts tab --}}
                    <div id="tabpanel-charts-{{ $cd['slug'] }}" class="hidden p-5 space-y-6">

                        {{-- Subject Averages --}}
                        <div>
                            <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Subject Averages</h3>
                            <p class="text-xs text-gray-400 mb-3">Pass mark (40) · Credit (50)</p>
                            <div class="space-y-1.5 max-w-2xl">
                                @foreach($cd['subjects'] as $subj)
                                @php $bc = $subj['average'] >= 60 ? 'bg-blue-500' : ($subj['average'] >= 40 ? 'bg-amber-400' : 'bg-red-400'); @endphp
                                <div class="flex items-center gap-3">
                                    <span class="text-xs text-gray-600 w-32 text-right shrink-0 truncate">{{ $subj['subject'] }}</span>
                                    <div class="flex-1 relative h-5 bg-gray-100 rounded overflow-hidden">
                                        <div class="{{ $bc }} h-full rounded flex items-center pl-2" style="width:{{ min($subj['average'],100) }}%">
                                            <span class="text-xs font-bold text-white">{{ $subj['average'] }}</span>
                                        </div>
                                        <div class="absolute inset-y-0 border-l border-dashed border-gray-400" style="left:40%"></div>
                                        <div class="absolute inset-y-0 border-l border-dashed border-gray-300" style="left:50%"></div>
                                    </div>
                                    <span class="text-xs font-bold w-8 shrink-0 {{ $subj['average'] >= 60 ? 'text-blue-600' : ($subj['average'] >= 40 ? 'text-amber-500' : 'text-red-500') }}">{{ $subj['average'] }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Grade Distribution --}}
                        <div>
                            <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Grade Distribution</h3>
                            <p class="text-xs text-gray-400 mb-2">Share of students in every grade band, per subject</p>
                            <div class="flex gap-4 text-xs mb-3">
                                <span class="flex items-center gap-1"><span class="inline-block w-3 h-3 rounded bg-blue-500"></span> A ({{ $cd['isJSS'] ? '≥70' : '≥75' }})</span>
                                <span class="flex items-center gap-1"><span class="inline-block w-3 h-3 rounded bg-green-600"></span> B ({{ $cd['isJSS'] ? '60–69' : '65–74' }})</span>
                                <span class="flex items-center gap-1"><span class="inline-block w-3 h-3 rounded bg-teal-600"></span> C (50–{{ $cd['isJSS'] ? '59' : '64' }})</span>
                                <span class="flex items-center gap-1"><span class="inline-block w-3 h-3 rounded bg-amber-500"></span> P (40–49)</span>
                                <span class="flex items-center gap-1"><span class="inline-block w-3 h-3 rounded bg-red-500"></span> F (&lt;40)</span>
                            </div>
                            <div class="space-y-1.5 max-w-2xl">
                                @foreach($cd['subjects'] as $subj)
                                @php $tot = max($subj['students'], 1); @endphp
                                <div class="flex items-center gap-3">
                                    <span class="text-xs text-gray-600 w-32 text-right shrink-0 truncate">{{ $subj['subject'] }}</span>
                                    <div class="flex-1 flex h-5 rounded overflow-hidden bg-gray-100">
                                        @if($subj['A']>0)<div class="bg-blue-500 flex items-center justify-center" style="width:{{ $subj['A']/$tot*100 }}%"><span class="text-xs font-bold text-white">{{ $subj['A'] }}</span></div>@endif
                                        @if($subj['B']>0)<div class="bg-green-600 flex items-center justify-center" style="width:{{ $subj['B']/$tot*100 }}%"><span class="text-xs font-bold text-white">{{ $subj['B'] }}</span></div>@endif
                                        @if($subj['C']>0)<div class="bg-teal-600 flex items-center justify-center" style="width:{{ $subj['C']/$tot*100 }}%"><span class="text-xs font-bold text-white">{{ $subj['C'] }}</span></div>@endif
                                        @if($subj['P']>0)<div class="bg-amber-500 flex items-center justify-center" style="width:{{ $subj['P']/$tot*100 }}%"><span class="text-xs font-bold text-white">{{ $subj['P'] }}</span></div>@endif
                                        @if($subj['F']>0)<div class="bg-red-500 flex items-center justify-center" style="width:{{ $subj['F']/$tot*100 }}%"><span class="text-xs font-bold text-white">{{ $subj['F'] }}</span></div>@endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Term-by-term subject average --}}
                        <div>
                            <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Term-by-term Subject Average</h3>
                            <p class="text-xs text-gray-400 mb-2">Average term total per subject in the 1st, 2nd and 3rd term</p>
                            <div class="flex gap-4 text-xs mb-3">
                                <span class="flex items-center gap-1"><span class="inline-block w-3 h-3 rounded bg-blue-500"></span> 1st term</span>
                                <span class="flex items-center gap-1"><span class="inline-block w-3 h-3 rounded bg-green-600"></span> 2nd term</span>
                                <span class="flex items-center gap-1"><span class="inline-block w-3 h-3 rounded bg-violet-600"></span> 3rd term</span>
                            </div>
                            <div class="space-y-3 max-w-2xl">
                                @foreach($cd['subjects'] as $subj)
                                <div class="flex items-start gap-3">
                                    <span class="text-xs text-gray-600 w-32 text-right shrink-0 truncate pt-1">{{ $subj['subject'] }}</span>
                                    <div class="flex-1 space-y-1">
                                        @if($subj['t1']>0)
                                        <div class="relative h-4 bg-gray-100 rounded overflow-hidden">
                                            <div class="bg-blue-500 h-full rounded flex items-center pl-1.5" style="width:{{ min($subj['t1'],100) }}%">
                                                <span class="text-xs font-bold text-white whitespace-nowrap">{{ $subj['t1'] }}</span>
                                            </div>
                                        </div>
                                        @endif
                                        @if($subj['t2']>0)
                                        <div class="relative h-4 bg-gray-100 rounded overflow-hidden">
                                            <div class="bg-green-600 h-full rounded flex items-center pl-1.5" style="width:{{ min($subj['t2'],100) }}%">
                                                <span class="text-xs font-bold text-white whitespace-nowrap">{{ $subj['t2'] }}</span>
                                            </div>
                                        </div>
                                        @endif
                                        @if($subj['t3']>0)
                                        <div class="relative h-4 bg-gray-100 rounded overflow-hidden">
                                            <div class="bg-violet-600 h-full rounded flex items-center pl-1.5" style="width:{{ min($subj['t3'],100) }}%">
                                                <span class="text-xs font-bold text-white whitespace-nowrap">{{ $subj['t3'] }}</span>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Spread of student averages --}}
                        <div>
                            <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Spread of Student Averages</h3>
                            <p class="text-xs text-gray-400 mb-3">Number of students in every cumulative-average range</p>
                            @php $maxSpreadC = max(array_values($cd['spread'])); @endphp
                            <div class="space-y-2.5 max-w-sm">
                                @foreach($cd['spread'] as $label => $count)
                                <div class="flex items-center gap-3">
                                    <span class="text-xs font-medium text-gray-500 w-14 text-right shrink-0">{{ $label }}</span>
                                    <div class="flex-1 bg-gray-100 rounded-full h-7 relative overflow-hidden">
                                        @if($count > 0 && $maxSpreadC > 0)
                                        <div class="h-full rounded-full {{ $label === '<40' ? 'bg-red-400' : ($label === '80+' ? 'bg-blue-500' : 'bg-indigo-400') }}"
                                             style="width:{{ ($count / $maxSpreadC) * 100 }}%"></div>
                                        @endif
                                        <span class="absolute inset-y-0 left-3 flex items-center text-xs font-bold text-gray-700">
                                            {{ $count > 0 ? $count . ' student' . ($count > 1 ? 's' : '') : '—' }}
                                        </span>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                    </div>{{-- /charts tab --}}

                    {{-- Comprehensive Analysis tab --}}
                    <div id="tabpanel-comprehensive-{{ $cd['slug'] }}" class="hidden p-5 overflow-x-auto">

                        {{-- Formal Header --}}
                        <div class="text-center mb-5">
                            <p class="font-bold text-sm uppercase tracking-wide">Nigerian Navy Secondary School, Iresa-Apa, Ogbomoso</p>
                            <p class="text-sm mt-0.5">{{ $currentTerm }} Term &nbsp;&middot;&nbsp; {{ $session }} Session &nbsp;&middot;&nbsp; Examination</p>
                            <p class="font-bold text-base uppercase mt-1">{{ $cd['class'] }} Result Analysis</p>
                        </div>

                        @if($cd['isJSS'])
                        {{-- ===== JSS Format: A B C P F ===== --}}
                        <table class="w-full text-xs border-collapse border border-gray-500 whitespace-nowrap">
                            <thead>
                                <tr class="bg-gray-200 text-black">
                                    <th class="border border-gray-500 px-2 py-2 text-center">S/N</th>
                                    <th class="border border-gray-500 px-3 py-2 text-left">SUBJECT</th>
                                    <th class="border border-gray-500 px-2 py-2 text-center">A<br><span class="font-normal text-gray-800">(≥70)</span></th>
                                    <th class="border border-gray-500 px-2 py-2 text-center">B<br><span class="font-normal text-gray-800">(60–69)</span></th>
                                    <th class="border border-gray-500 px-2 py-2 text-center">C<br><span class="font-normal text-gray-800">(50–59)</span></th>
                                    <th class="border border-gray-500 px-2 py-2 text-center">P<br><span class="font-normal text-gray-800">(40–49)</span></th>
                                    <th class="border border-gray-500 px-2 py-2 text-center">F<br><span class="font-normal text-gray-800">(&lt;40)</span></th>
                                    <th class="border border-gray-500 px-2 py-2 text-center"><span class="font-normal text-gray-800">Total<br>Students</span></th>
                                    <th class="border border-gray-500 px-2 py-2 text-center"><span class="font-normal text-gray-800">No of<br>Pass</span></th>
                                    <th class="border border-gray-500 px-2 py-2 text-center"><span class="font-normal text-gray-800">No of<br>Fail</span></th>
                                    <th class="border border-gray-500 px-2 py-2 text-center"><span class="font-normal text-gray-800">Credit<br>&amp; Above</span></th>
                                    <th class="border border-gray-500 px-2 py-2 text-center"><span class="font-normal text-gray-800">% Credit<br>&amp; Above</span></th>
                                    <th class="border border-gray-500 px-2 py-2 text-center"><span class="font-normal text-gray-800">%<br>Passed</span></th>
                                    <th class="border border-gray-500 px-2 py-2 text-center"><span class="font-normal text-gray-800">%<br>Failed</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cd['subjects'] as $si => $subj)
                                <tr class="{{ $si % 2 === 0 ? 'bg-white' : 'bg-gray-50' }} hover:bg-blue-50 transition-colors">
                                    <td class="border border-gray-300 px-2 py-1.5 text-center text-gray-500">{{ $si + 1 }}</td>
                                    <td class="border border-gray-300 px-3 py-1.5 font-semibold text-gray-800">{{ $subj['subject'] }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-bold text-blue-700">{{ $subj['A'] }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-semibold text-green-700">{{ $subj['B'] }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-semibold text-teal-700">{{ $subj['C'] }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-semibold text-amber-600">{{ $subj['P'] }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-semibold text-red-600">{{ $subj['F'] }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center text-gray-700">{{ $subj['students'] }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-bold text-emerald-700">{{ $subj['noPass'] }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-bold text-red-600">{{ $subj['noFail'] }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-bold text-violet-700">{{ $subj['creditAbove'] }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-bold {{ $subj['creditPct'] >= 50 ? 'text-emerald-700' : 'text-red-600' }}">{{ $subj['creditPct'] }}%</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-bold {{ $subj['passPct'] >= 50 ? 'text-emerald-700' : 'text-red-600' }}">{{ $subj['passPct'] }}%</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-semibold text-red-500">{{ $subj['failPct'] }}%</td>
                                </tr>
                                @endforeach
                                {{-- Totals row --}}
                                <tr class="bg-gray-800 text-white font-bold">
                                    <td class="border border-gray-600 px-2 py-2 text-center" colspan="2">TOTAL</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center">{{ collect($cd['subjects'])->sum('A') }}</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center">{{ collect($cd['subjects'])->sum('B') }}</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center">{{ collect($cd['subjects'])->sum('C') }}</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center">{{ collect($cd['subjects'])->sum('P') }}</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center">{{ collect($cd['subjects'])->sum('F') }}</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center">{{ $cd['totalSubjStudents'] }}</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center text-emerald-300">{{ $cd['totalClassPass'] }}</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center text-red-300">{{ $cd['totalClassFail'] }}</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center text-violet-300">{{ $cd['totalCreditAbove'] }}</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center {{ $cd['overallCreditPct'] >= 50 ? 'text-emerald-300' : 'text-red-300' }}">{{ $cd['overallCreditPct'] }}%</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center {{ $cd['overallPassPct'] >= 50 ? 'text-emerald-300' : 'text-red-300' }}">{{ $cd['overallPassPct'] }}%</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center text-red-300">{{ $cd['overallFailPct'] }}%</td>
                                </tr>
                            </tbody>
                        </table>

                        @else
                        {{-- ===== SS Format: WAEC A1–F9 ===== --}}
                        <table class="w-full text-xs border-collapse border border-gray-500 whitespace-nowrap">
                            <thead>
                                <tr class="bg-gray-200 text-black">
                                    <th class="border border-gray-500 px-1 py-2 text-center">S/N</th>
                                    <th class="border border-gray-500 px-2 py-2 text-left">SUBJECT</th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">A1<br><span class="font-normal text-gray-800">(75–100)</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">B2<br><span class="font-normal text-gray-800">(70–74)</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">B3<br><span class="font-normal text-gray-800">(65–69)</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">C4<br><span class="font-normal text-gray-800">(60–64)</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">C5<br><span class="font-normal text-gray-800">(55–59)</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">C6<br><span class="font-normal text-gray-800">(50–54)</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">D7<br><span class="font-normal text-gray-800">(45–49)</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">E8<br><span class="font-normal text-gray-800">(40–44)</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">F9<br><span class="font-normal text-gray-800">(&lt;40)</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">Pass<span class="font-normal text-gray-800">No of<br>Pass</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center"><span class="font-normal text-gray-800">No of<br>Fail</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center"><span class="font-normal text-gray-800">Credit<br>&amp; Above</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center"><span class="font-normal text-gray-800">% Credit<br>&amp; Above</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center"><span class="font-normal text-gray-800">%<br>Pass</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center"><span class="font-normal text-gray-800">%<br>Fail</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cd['subjects'] as $si => $subj)
                                <tr class="{{ $si % 2 === 0 ? 'bg-white' : 'bg-gray-50' }} hover:bg-blue-50 transition-colors">
                                    <td class="border border-gray-300 px-1 py-1.5 text-center text-gray-500">{{ $si + 1 }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 font-semibold text-gray-800">{{ $subj['subject'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-bold text-blue-700">{{ $subj['w_A1'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-semibold text-green-700">{{ $subj['w_B2'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-semibold text-green-600">{{ $subj['w_B3'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-semibold text-teal-700">{{ $subj['w_C4'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-semibold text-teal-600">{{ $subj['w_C5'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-semibold text-teal-500">{{ $subj['w_C6'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-semibold text-amber-600">{{ $subj['w_D7'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-semibold text-amber-500">{{ $subj['w_E8'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-bold text-red-600">{{ $subj['w_F9'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-bold text-emerald-700">{{ $subj['noPass'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-bold text-red-600">{{ $subj['noFail'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-bold text-violet-700">{{ $subj['creditAbove'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-bold {{ $subj['creditPct'] >= 50 ? 'text-emerald-700' : 'text-red-600' }}">{{ $subj['creditPct'] }}%</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-bold {{ $subj['passPct'] >= 50 ? 'text-emerald-700' : 'text-red-600' }}">{{ $subj['passPct'] }}%</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-semibold text-red-500">{{ $subj['failPct'] }}%</td>
                                </tr>
                                @endforeach
                                {{-- Totals row --}}
                                <tr class="bg-gray-800 text-white font-bold">
                                    <td class="border border-gray-600 px-1 py-2 text-center" colspan="2">TOTAL</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center">{{ collect($cd['subjects'])->sum('w_A1') }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center">{{ collect($cd['subjects'])->sum('w_B2') }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center">{{ collect($cd['subjects'])->sum('w_B3') }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center">{{ collect($cd['subjects'])->sum('w_C4') }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center">{{ collect($cd['subjects'])->sum('w_C5') }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center">{{ collect($cd['subjects'])->sum('w_C6') }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center">{{ collect($cd['subjects'])->sum('w_D7') }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center">{{ collect($cd['subjects'])->sum('w_E8') }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center text-red-300">{{ collect($cd['subjects'])->sum('w_F9') }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center text-emerald-300">{{ $cd['totalClassPass'] }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center text-red-300">{{ $cd['totalClassFail'] }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center text-violet-300">{{ $cd['totalCreditAbove'] }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center {{ $cd['overallCreditPct'] >= 50 ? 'text-emerald-300' : 'text-red-300' }}">{{ $cd['overallCreditPct'] }}%</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center {{ $cd['overallPassPct'] >= 50 ? 'text-emerald-300' : 'text-red-300' }}">{{ $cd['overallPassPct'] }}%</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center text-red-300">{{ $cd['overallFailPct'] }}%</td>
                                </tr>
                            </tbody>
                        </table>
                        @endif

                        {{-- Summary Footer --}}
                        <div class="mt-5 flex flex-wrap gap-6 p-4 bg-gray-50 rounded-xl border border-gray-200">
                            <div class="text-center">
                                <div class="text-xs text-gray-500 uppercase tracking-wide mb-1">% Credit &amp; Above</div>
                                <div class="text-2xl font-bold text-violet-700">{{ $cd['overallCreditPct'] }}%</div>
                            </div>
                            <div class="text-center">
                                <div class="text-xs text-gray-500 uppercase tracking-wide mb-1">% Passed</div>
                                <div class="text-2xl font-bold text-emerald-700">{{ $cd['overallPassPct'] }}%</div>
                            </div>
                            <div class="text-center">
                                <div class="text-xs text-gray-500 uppercase tracking-wide mb-1">% Failed</div>
                                <div class="text-2xl font-bold text-red-600">{{ $cd['overallFailPct'] }}%</div>
                            </div>
                            <div class="text-center">
                                <div class="text-xs text-gray-500 uppercase tracking-wide mb-1">Total Entries</div>
                                <div class="text-2xl font-bold text-gray-700">{{ $cd['totalSubjStudents'] }}</div>
                            </div>
                        </div>

                        {{-- Charts --}}
                        <div class="mt-6 space-y-6">

                            {{-- Bar chart: % Passed per subject --}}
                            <div>
                                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Chart: % Passed per Subject</h3>
                                <p class="text-xs text-gray-400 mb-3">Percentage of students who passed (≥40) in each subject</p>
                                <div class="space-y-1.5 max-w-2xl">
                                    @foreach($cd['subjects'] as $subj)
                                    <div class="flex items-center gap-3">
                                        <span class="text-xs text-gray-600 w-36 text-right shrink-0 truncate">{{ $subj['subject'] }}</span>
                                        <div class="flex-1 relative h-6 bg-gray-100 rounded overflow-hidden">
                                            @php $pPct = $subj['passPct']; @endphp
                                            <div class="h-full rounded flex items-center pl-2
                                                {{ $pPct >= 80 ? 'bg-emerald-500' : ($pPct >= 60 ? 'bg-blue-500' : ($pPct >= 40 ? 'bg-amber-400' : 'bg-red-500')) }}"
                                                 style="width: {{ max($pPct, 0) }}%">
                                                @if($pPct >= 10)
                                                <span class="text-xs font-bold text-white">{{ $pPct }}%</span>
                                                @endif
                                            </div>
                                            @if($pPct < 10)
                                            <span class="absolute inset-y-0 left-2 flex items-center text-xs font-bold text-gray-700">{{ $pPct }}%</span>
                                            @endif
                                        </div>
                                        <span class="text-xs font-bold w-10 shrink-0 {{ $pPct >= 80 ? 'text-emerald-600' : ($pPct >= 60 ? 'text-blue-600' : ($pPct >= 40 ? 'text-amber-600' : 'text-red-600')) }}">{{ $pPct }}%</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Bar chart: % Credit & Above per subject --}}
                            <div>
                                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Chart: % Credit &amp; Above per Subject</h3>
                                <p class="text-xs text-gray-400 mb-3">Percentage of students who scored credit (≥50) in each subject</p>
                                <div class="space-y-1.5 max-w-2xl">
                                    @foreach($cd['subjects'] as $subj)
                                    <div class="flex items-center gap-3">
                                        <span class="text-xs text-gray-600 w-36 text-right shrink-0 truncate">{{ $subj['subject'] }}</span>
                                        <div class="flex-1 relative h-6 bg-gray-100 rounded overflow-hidden">
                                            @php $cPct = $subj['creditPct']; @endphp
                                            <div class="h-full rounded flex items-center pl-2
                                                {{ $cPct >= 80 ? 'bg-violet-600' : ($cPct >= 60 ? 'bg-violet-400' : ($cPct >= 40 ? 'bg-amber-400' : 'bg-red-500')) }}"
                                                 style="width: {{ max($cPct, 0) }}%">
                                                @if($cPct >= 10)
                                                <span class="text-xs font-bold text-white">{{ $cPct }}%</span>
                                                @endif
                                            </div>
                                            @if($cPct < 10)
                                            <span class="absolute inset-y-0 left-2 flex items-center text-xs font-bold text-gray-700">{{ $cPct }}%</span>
                                            @endif
                                        </div>
                                        <span class="text-xs font-bold w-10 shrink-0 text-violet-700">{{ $cPct }}%</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Overall Pass vs Fail (pie visual) --}}
                            <div>
                                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Overall Pass vs Fail</h3>
                                <p class="text-xs text-gray-400 mb-3">Aggregate across all subjects and all students</p>
                                <div class="flex items-center gap-8 flex-wrap">
                                    @php
                                        $passAngle = round($cd['overallPassPct'] / 100 * 360);
                                    @endphp
                                    <div class="relative w-32 h-32 shrink-0">
                                        <div class="w-32 h-32 rounded-full"
                                             style="background: conic-gradient(#10b981 0deg {{ $passAngle }}deg, #ef4444 {{ $passAngle }}deg 360deg);">
                                        </div>
                                        <div class="absolute inset-3 rounded-full bg-white flex flex-col items-center justify-center">
                                            <span class="text-sm font-bold text-gray-800">{{ $cd['overallPassPct'] }}%</span>
                                            <span class="text-xs text-gray-400">passed</span>
                                        </div>
                                    </div>
                                    <div class="space-y-3">
                                        <div class="flex items-center gap-3">
                                            <span class="w-5 h-5 rounded bg-emerald-500 shrink-0 inline-block"></span>
                                            <div>
                                                <div class="text-sm font-bold text-emerald-700">{{ $cd['overallPassPct'] }}% Passed</div>
                                                <div class="text-xs text-gray-400">{{ $cd['totalClassPass'] }} entries ≥ 40</div>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="w-5 h-5 rounded bg-red-500 shrink-0 inline-block"></span>
                                            <div>
                                                <div class="text-sm font-bold text-red-600">{{ $cd['overallFailPct'] }}% Failed</div>
                                                <div class="text-xs text-gray-400">{{ $cd['totalClassFail'] }} entries &lt; 40</div>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="w-5 h-5 rounded bg-violet-500 shrink-0 inline-block"></span>
                                            <div>
                                                <div class="text-sm font-bold text-violet-700">{{ $cd['overallCreditPct'] }}% Credit &amp; Above</div>
                                                <div class="text-xs text-gray-400">{{ $cd['totalCreditAbove'] }} entries ≥ 50</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>{{-- /charts --}}

                    </div>{{-- /comprehensive tab --}}

                </div>{{-- /tabs card --}}
            </div>{{-- /class panel --}}
            @endforeach

            {{-- ================================================ --}}
            {{-- COMBINED YEAR-GROUP PANELS                          --}}
            {{-- ================================================ --}}
            @foreach($groupData as $gd)
            <div id="panel-grp-{{ $gd['slug'] }}" class="hidden space-y-3">

                {{-- Group header --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm px-5 py-3 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-gray-800">
                            {{ $gd['group'] }} — Combined Analysis &mdash; {{ $session }}
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">
                            {{ implode(', ', $gd['classes']) }}
                            &nbsp;&middot;&nbsp; {{ $gd['studentCount'] }} students across {{ count($gd['classes']) }} arms
                        </p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="text-xs px-2.5 py-1 rounded-full font-semibold {{ $gd['isJSS'] ? 'bg-blue-100 text-blue-700' : 'bg-violet-100 text-violet-700' }}">
                            {{ $gd['isJSS'] ? 'Junior Combined' : 'Senior Combined' }}
                        </span>
                        <a href="{{ route('result.analysis.group.export', ['session' => $session, 'term' => $currentTerm, 'group' => $gd['group']]) }}"
                            target="_blank"
                            class="inline-flex items-center gap-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                            </svg>
                            Export PDF
                        </a>
                    </div>
                </div>

                {{-- Summary strip --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm flex divide-x divide-gray-100">
                    <div class="flex-1 px-4 py-3 text-center">
                        <div class="text-xl font-bold text-blue-600">{{ $gd['studentCount'] }}</div>
                        <div class="text-xs text-gray-500 mt-0.5">Students</div>
                    </div>
                    <div class="flex-1 px-4 py-3 text-center">
                        <div class="text-xl font-bold text-violet-600">{{ $gd['overallCreditPct'] }}%</div>
                        <div class="text-xs text-gray-500 mt-0.5">Credit &amp; Above</div>
                    </div>
                    <div class="flex-1 px-4 py-3 text-center">
                        <div class="text-xl font-bold text-emerald-600">{{ $gd['overallPassPct'] }}%</div>
                        <div class="text-xs text-gray-500 mt-0.5">% Passed</div>
                    </div>
                    <div class="flex-1 px-4 py-3 text-center">
                        <div class="text-xl font-bold text-red-600">{{ $gd['overallFailPct'] }}%</div>
                        <div class="text-xs text-gray-500 mt-0.5">% Failed</div>
                    </div>
                    <div class="flex-1 px-4 py-3 text-center">
                        <div class="text-xl font-bold text-gray-700">{{ count($gd['subjects']) }}</div>
                        <div class="text-xs text-gray-500 mt-0.5">Subjects</div>
                    </div>
                </div>

                {{-- Comprehensive Analysis Table --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-gray-800">{{ $gd['group'] }} Comprehensive Subject Analysis</h3>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $currentTerm }} Term &middot; {{ $session }} Session &middot; All arms combined</p>
                        </div>
                        @if($gd['isJSS'])
                        <span class="text-xs text-gray-500 bg-gray-100 px-2 py-0.5 rounded-full">A ≥70 &nbsp;|&nbsp; B 60–69 &nbsp;|&nbsp; C 50–59 &nbsp;|&nbsp; P 40–49 &nbsp;|&nbsp; F &lt;40</span>
                        @else
                        <span class="text-xs text-gray-500 bg-gray-100 px-2 py-0.5 rounded-full">A1≥75 &nbsp;B2 70–74 &nbsp;B3 65–69 &nbsp;C4 60–64 &nbsp;C5 55–59 &nbsp;C6 50–54 &nbsp;D7 45–49 &nbsp;E8 40–44 &nbsp;F9&lt;40</span>
                        @endif
                    </div>
                    <div class="p-4 overflow-x-auto">

                        @if($gd['isJSS'])
                        {{-- JSS Combined Table --}}
                        <table class="w-full text-xs border-collapse border border-gray-500 whitespace-nowrap">
                            <thead>
                                <tr class="bg-gray-200 text-black">
                                    <th class="border border-gray-500 px-2 py-2 text-center">S/N</th>
                                    <th class="border border-gray-500 px-3 py-2 text-left">SUBJECT</th>
                                    <th class="border border-gray-500 px-2 py-2 text-center">A<br><span class="font-normal text-gray-800">(≥70)</span></th>
                                    <th class="border border-gray-500 px-2 py-2 text-center">B<br><span class="font-normal text-gray-800">(60–69)</span></th>
                                    <th class="border border-gray-500 px-2 py-2 text-center">C<br><span class="font-normal text-gray-800">(50–59)</span></th>
                                    <th class="border border-gray-500 px-2 py-2 text-center">P<br><span class="font-normal text-gray-800">(40–49)</span></th>
                                    <th class="border border-gray-500 px-2 py-2 text-center">F<br><span class="font-normal text-gray-800">(&lt;40)</span></th>
                                    <th class="border border-gray-500 px-2 py-2 text-center">Total<br>Students</th>
                                    <th class="border border-gray-500 px-2 py-2 text-center">No of<br>Pass</th>
                                    <th class="border border-gray-500 px-2 py-2 text-center">No of<br>Fail</th>
                                    <th class="border border-gray-500 px-2 py-2 text-center">Credit<br>&amp; Above</th>
                                    <th class="border border-gray-500 px-2 py-2 text-center">% Credit<br>&amp; Above</th>
                                    <th class="border border-gray-500 px-2 py-2 text-center">%<br>Passed</th>
                                    <th class="border border-gray-500 px-2 py-2 text-center">%<br>Failed</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($gd['subjects'] as $si => $subj)
                                <tr class="{{ $si % 2 === 0 ? 'bg-white' : 'bg-gray-50' }} hover:bg-blue-50">
                                    <td class="border border-gray-300 px-2 py-1.5 text-center text-gray-400">{{ $si + 1 }}</td>
                                    <td class="border border-gray-300 px-3 py-1.5 font-semibold text-gray-800">{{ $subj['subject'] }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-bold text-blue-700">{{ $subj['A'] }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-semibold text-green-700">{{ $subj['B'] }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-semibold text-teal-700">{{ $subj['C'] }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-semibold text-amber-600">{{ $subj['P'] }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-semibold text-red-600">{{ $subj['F'] }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center text-gray-700">{{ $subj['students'] }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-bold text-emerald-700">{{ $subj['noPass'] }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-bold text-red-600">{{ $subj['noFail'] }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-bold text-violet-700">{{ $subj['creditAbove'] }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-bold {{ $subj['creditPct'] >= 50 ? 'text-emerald-700' : 'text-red-600' }}">{{ $subj['creditPct'] }}%</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-bold {{ $subj['passPct'] >= 50 ? 'text-emerald-700' : 'text-red-600' }}">{{ $subj['passPct'] }}%</td>
                                    <td class="border border-gray-300 px-2 py-1.5 text-center font-semibold text-red-500">{{ $subj['failPct'] }}%</td>
                                </tr>
                                @endforeach
                                <tr class="bg-gray-800 text-white font-bold">
                                    <td class="border border-gray-600 px-2 py-2 text-center" colspan="2">TOTAL</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center">{{ collect($gd['subjects'])->sum('A') }}</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center">{{ collect($gd['subjects'])->sum('B') }}</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center">{{ collect($gd['subjects'])->sum('C') }}</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center">{{ collect($gd['subjects'])->sum('P') }}</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center text-red-300">{{ collect($gd['subjects'])->sum('F') }}</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center">{{ $gd['totalSubjStudents'] }}</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center text-emerald-300">{{ $gd['totalClassPass'] }}</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center text-red-300">{{ $gd['totalClassFail'] }}</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center text-violet-300">{{ $gd['totalCreditAbove'] }}</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center">{{ $gd['overallCreditPct'] }}%</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center">{{ $gd['overallPassPct'] }}%</td>
                                    <td class="border border-gray-600 px-2 py-2 text-center text-red-300">{{ $gd['overallFailPct'] }}%</td>
                                </tr>
                            </tbody>
                        </table>

                        @else
                        {{-- SS WAEC Combined Table --}}
                        <table class="w-full text-xs border-collapse border border-gray-500 whitespace-nowrap">
                            <thead>
                                <tr class="bg-gray-200 text-black">
                                    <th class="border border-gray-500 px-1 py-2 text-center">S/N</th>
                                    <th class="border border-gray-500 px-2 py-2 text-left">SUBJECT</th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">A1<br><span class="font-normal text-gray-800">(75+)</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">B2<br><span class="font-normal text-gray-800">(70–74)</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">B3<br><span class="font-normal text-gray-800">(65–69)</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">C4<br><span class="font-normal text-gray-800">(60–64)</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">C5<br><span class="font-normal text-gray-800">(55–59)</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">C6<br><span class="font-normal text-gray-800">(50–54)</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">D7<br><span class="font-normal text-gray-800">(45–49)</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">E8<br><span class="font-normal text-gray-800">(40–44)</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">F9<br><span class="font-normal text-gray-800">(&lt;40)</span></th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">No of<br>Pass</th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">No of<br>Fail</th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">Credit<br>&amp;Above</th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">%Credit<br>&amp;Above</th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">%<br>Pass</th>
                                    <th class="border border-gray-500 px-1 py-2 text-center">%<br>Fail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($gd['subjects'] as $si => $subj)
                                <tr class="{{ $si % 2 === 0 ? 'bg-white' : 'bg-gray-50' }} hover:bg-blue-50">
                                    <td class="border border-gray-300 px-1 py-1.5 text-center text-gray-400">{{ $si + 1 }}</td>
                                    <td class="border border-gray-300 px-2 py-1.5 font-semibold text-gray-800">{{ $subj['subject'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-bold text-blue-700">{{ $subj['w_A1'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-semibold text-green-700">{{ $subj['w_B2'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-semibold text-green-600">{{ $subj['w_B3'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-semibold text-teal-700">{{ $subj['w_C4'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-semibold text-teal-600">{{ $subj['w_C5'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-semibold text-teal-500">{{ $subj['w_C6'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-semibold text-amber-600">{{ $subj['w_D7'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-semibold text-amber-500">{{ $subj['w_E8'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-bold text-red-600">{{ $subj['w_F9'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-bold text-emerald-700">{{ $subj['noPass'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-bold text-red-600">{{ $subj['noFail'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-bold text-violet-700">{{ $subj['creditAbove'] }}</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-bold {{ $subj['creditPct'] >= 50 ? 'text-emerald-700' : 'text-red-600' }}">{{ $subj['creditPct'] }}%</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-bold {{ $subj['passPct'] >= 50 ? 'text-emerald-700' : 'text-red-600' }}">{{ $subj['passPct'] }}%</td>
                                    <td class="border border-gray-300 px-1 py-1.5 text-center font-semibold text-red-500">{{ $subj['failPct'] }}%</td>
                                </tr>
                                @endforeach
                                <tr class="bg-gray-800 text-white font-bold">
                                    <td class="border border-gray-600 px-1 py-2 text-center" colspan="2">TOTAL</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center">{{ collect($gd['subjects'])->sum('w_A1') }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center">{{ collect($gd['subjects'])->sum('w_B2') }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center">{{ collect($gd['subjects'])->sum('w_B3') }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center">{{ collect($gd['subjects'])->sum('w_C4') }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center">{{ collect($gd['subjects'])->sum('w_C5') }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center">{{ collect($gd['subjects'])->sum('w_C6') }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center">{{ collect($gd['subjects'])->sum('w_D7') }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center">{{ collect($gd['subjects'])->sum('w_E8') }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center text-red-300">{{ collect($gd['subjects'])->sum('w_F9') }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center text-emerald-300">{{ $gd['totalClassPass'] }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center text-red-300">{{ $gd['totalClassFail'] }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center text-violet-300">{{ $gd['totalCreditAbove'] }}</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center">{{ $gd['overallCreditPct'] }}%</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center">{{ $gd['overallPassPct'] }}%</td>
                                    <td class="border border-gray-600 px-1 py-2 text-center text-red-300">{{ $gd['overallFailPct'] }}%</td>
                                </tr>
                            </tbody>
                        </table>
                        @endif

                        {{-- Summary footer --}}
                        <div class="mt-4 flex flex-wrap gap-6 p-4 bg-gray-50 rounded-xl border border-gray-200">
                            <div class="text-center">
                                <div class="text-xs text-gray-500 uppercase tracking-wide mb-1">% Credit &amp; Above</div>
                                <div class="text-2xl font-bold text-violet-700">{{ $gd['overallCreditPct'] }}%</div>
                            </div>
                            <div class="text-center">
                                <div class="text-xs text-gray-500 uppercase tracking-wide mb-1">% Passed</div>
                                <div class="text-2xl font-bold text-emerald-700">{{ $gd['overallPassPct'] }}%</div>
                            </div>
                            <div class="text-center">
                                <div class="text-xs text-gray-500 uppercase tracking-wide mb-1">% Failed</div>
                                <div class="text-2xl font-bold text-red-600">{{ $gd['overallFailPct'] }}%</div>
                            </div>
                        </div>

                        {{-- Charts --}}
                        <div class="mt-6 space-y-6">
                            {{-- Bar: % passed per subject --}}
                            <div>
                                <h4 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Charts Showing % Passed per Subject</h4>
                                <p class="text-xs text-gray-400 mb-3">Percentage of students who passed (≥40) in each subject — {{ $gd['group'] }} combined</p>
                                <div class="space-y-1.5 max-w-2xl">
                                    @foreach($gd['subjects'] as $subj)
                                    <div class="flex items-center gap-3">
                                        <span class="text-xs text-gray-600 w-36 text-right shrink-0 truncate">{{ $subj['subject'] }}</span>
                                        <div class="flex-1 relative h-6 bg-gray-100 rounded overflow-hidden">
                                            @php $p = $subj['passPct']; @endphp
                                            <div class="h-full rounded flex items-center pl-2 {{ $p >= 80 ? 'bg-emerald-500' : ($p >= 60 ? 'bg-blue-500' : ($p >= 40 ? 'bg-amber-400' : 'bg-red-500')) }}"
                                                 style="width:{{ max($p,0) }}%">
                                                @if($p >= 10)<span class="text-xs font-bold text-white">{{ $p }}%</span>@endif
                                            </div>
                                            @if($p < 10)<span class="absolute inset-y-0 left-2 flex items-center text-xs font-bold text-gray-700">{{ $p }}%</span>@endif
                                        </div>
                                        <span class="text-xs font-bold w-10 shrink-0 {{ $p >= 80 ? 'text-emerald-600' : ($p >= 60 ? 'text-blue-600' : ($p >= 40 ? 'text-amber-600' : 'text-red-600')) }}">{{ $p }}%</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Pie visual --}}
                            <div>
                                <h4 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Pie Chart — Overall Percentage Passed and Failed</h4>
                                <div class="flex items-center gap-8 mt-3 flex-wrap">
                                    @php $passAngle = round($gd['overallPassPct'] / 100 * 360); @endphp
                                    <div class="relative w-36 h-36 shrink-0">
                                        <div class="w-36 h-36 rounded-full"
                                             style="background:conic-gradient(#10b981 0deg {{ $passAngle }}deg, #ef4444 {{ $passAngle }}deg 360deg);">
                                        </div>
                                        <div class="absolute inset-4 rounded-full bg-white flex flex-col items-center justify-center">
                                            <span class="text-base font-bold text-gray-800">{{ $gd['overallPassPct'] }}%</span>
                                            <span class="text-xs text-gray-400">passed</span>
                                        </div>
                                    </div>
                                    <div class="space-y-3">
                                        <div class="flex items-center gap-3">
                                            <span class="w-5 h-5 rounded bg-emerald-500 shrink-0"></span>
                                            <div>
                                                <div class="text-sm font-bold text-emerald-700">% Passed — {{ $gd['overallPassPct'] }}%</div>
                                                <div class="text-xs text-gray-400">{{ $gd['totalClassPass'] }} subject entries ≥ 40</div>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="w-5 h-5 rounded bg-red-500 shrink-0"></span>
                                            <div>
                                                <div class="text-sm font-bold text-red-600">% Failed — {{ $gd['overallFailPct'] }}%</div>
                                                <div class="text-xs text-gray-400">{{ $gd['totalClassFail'] }} subject entries &lt; 40</div>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="w-5 h-5 rounded bg-violet-500 shrink-0"></span>
                                            <div>
                                                <div class="text-sm font-bold text-violet-700">% Credit &amp; Above — {{ $gd['overallCreditPct'] }}%</div>
                                                <div class="text-xs text-gray-400">{{ $gd['totalCreditAbove'] }} subject entries ≥ 50</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>{{-- /charts --}}

                    </div>
                </div>{{-- /comprehensive table card --}}

            </div>{{-- /group panel --}}
            @endforeach

        </div>{{-- /right panel --}}
    </div>{{-- /split layout --}}

    @endif
</div>

<script>
function showPanel(id) {
    // Hide all right panels
    document.querySelectorAll('[id^="panel-"]').forEach(function(el) {
        el.classList.add('hidden');
    });
    // Show target
    var target = document.getElementById('panel-' + id);
    if (target) target.classList.remove('hidden');

    // Reset all nav buttons
    document.querySelectorAll('.nav-btn').forEach(function(btn) {
        btn.classList.remove('bg-blue-600', 'text-white');
        btn.classList.add('text-gray-700', 'hover:bg-gray-100');
    });
    // Highlight active button
    var activeBtn = document.getElementById('btn-' + id);
    if (activeBtn) {
        activeBtn.classList.add('bg-blue-600', 'text-white');
        activeBtn.classList.remove('text-gray-700', 'hover:bg-gray-100');
    }
}

function switchTab(slug, tab) {
    ['students', 'subjects', 'spread', 'charts', 'comprehensive'].forEach(function(t) {
        var panel = document.getElementById('tabpanel-' + t + '-' + slug);
        var btn   = document.getElementById('tab-' + t + '-' + slug);
        if (!panel || !btn) return;
        panel.classList.add('hidden');
        btn.classList.remove('border-blue-600', 'text-blue-600', 'bg-white');
        btn.classList.add('border-transparent', 'text-gray-500');
    });
    var ap = document.getElementById('tabpanel-' + tab + '-' + slug);
    var ab = document.getElementById('tab-' + tab + '-' + slug);
    if (ap) ap.classList.remove('hidden');
    if (ab) {
        ab.classList.add('border-blue-600', 'text-blue-600', 'bg-white');
        ab.classList.remove('border-transparent', 'text-gray-500');
    }
}
</script>

@include('dashboard.footer')
