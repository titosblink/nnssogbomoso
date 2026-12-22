@include('dashboard.header')
@include('dashboard.sidebar')
@include('dashboard.topbar')

<div>

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Annual / Cumulative Analysis</h1>
            <p class="text-xs text-gray-500 mt-0.5">
                Average of all available terms &mdash; {{ $session }} Session
            </p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <form method="GET" action="{{ route('cumulative.analysis') }}" class="flex items-center gap-2">
                <label class="text-sm text-gray-600 font-medium">Session:</label>
                <select name="session" onchange="this.form.submit()"
                    class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    @foreach($allSessions as $sess)
                    <option value="{{ $sess }}" {{ $sess == $session ? 'selected' : '' }}>{{ $sess }}</option>
                    @endforeach
                </select>
            </form>
            @if($canAnalyse && !empty($classData))
            <a href="{{ route('cumulative.analysis.export', ['session' => $session]) }}" target="_blank"
                class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-4 py-1.5 rounded-lg shadow-sm transition-colors">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                </svg>
                Export All PDF
            </a>
            @endif
        </div>
    </div>

    {{-- Terms availability badge --}}
    <div class="flex items-center gap-3 mb-4">
        <div class="flex items-center gap-2">
            <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Terms included:</span>

            {{-- 1st Term: show if it has data, or as pending if nothing at all --}}
            @if($hasT1)
            <span class="text-xs px-2.5 py-1 rounded-full font-semibold bg-emerald-100 text-emerald-700">1st Term ✓</span>
            @else
            <span class="text-xs px-2.5 py-1 rounded-full font-semibold bg-amber-100 text-amber-600">1st Term (pending)</span>
            @endif

            {{-- 2nd Term: show active if has data, pending if T1 done but T2 not, hidden if T1 not done --}}
            @if($hasT2)
            <span class="text-xs px-2.5 py-1 rounded-full font-semibold bg-emerald-100 text-emerald-700">2nd Term ✓</span>
            @elseif($hasT1)
            <span class="text-xs px-2.5 py-1 rounded-full font-semibold bg-amber-100 text-amber-600">2nd Term (pending)</span>
            @endif

            {{-- 3rd Term: show active if has data, pending if T1+T2 done but T3 not, hidden otherwise --}}
            @if($hasT3)
            <span class="text-xs px-2.5 py-1 rounded-full font-semibold bg-emerald-100 text-emerald-700">3rd Term ✓</span>
            @elseif($hasT1 && $hasT2)
            <span class="text-xs px-2.5 py-1 rounded-full font-semibold bg-amber-100 text-amber-600">3rd Term (pending)</span>
            @endif
        </div>
        @if($canAnalyse)
        <span class="text-xs bg-blue-50 text-blue-700 border border-blue-200 px-2.5 py-1 rounded-full font-semibold">
            {{ $hasT3 ? 'Full Annual Report (3 Terms)' : 'Mid-Year Report (2 Terms)' }}
        </span>
        @endif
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
            <div class="text-xs text-violet-100 leading-tight">School<br>Cum. Avg</div>
        </div>
        <div class="flex-1 bg-amber-500 rounded-xl px-4 py-3 text-white shadow-sm flex items-center gap-3 min-w-0">
            <div class="text-2xl font-bold shrink-0">{{ $overallPassRate }}%</div>
            <div class="text-xs text-amber-100 leading-tight">Overall<br>Pass Rate</div>
        </div>
    </div>

    {{-- Not enough data --}}
    @if(!$canAnalyse)
    <div class="bg-white rounded-xl border border-amber-200 p-10 text-center">
        <svg class="w-12 h-12 text-amber-300 mx-auto mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
        </svg>
        <p class="text-gray-700 font-semibold text-base">Not enough data for cumulative analysis</p>
        <p class="text-sm text-gray-500 mt-1">
            @if(!$hasT1 && !$hasT2)
                No term results found for <strong>{{ $session }}</strong>.
            @elseif($hasT1 && !$hasT2)
                Only 1st term results are available. At least <strong>1st and 2nd term</strong> results are required.
            @endif
        </p>
        <p class="text-xs text-gray-400 mt-3">Enter and archive both 1st and 2nd term scores to unlock this report.</p>
    </div>

    @elseif(empty($classData))
    <div class="bg-white rounded-xl border border-gray-200 p-10 text-center">
        <p class="text-gray-500 font-medium">No class data found for <strong>{{ $session }}</strong>.</p>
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
                <button onclick="showPanel('overview')" id="btn-overview"
                    class="nav-btn w-full text-left px-3 py-2.5 rounded-lg mx-1.5 my-0.5 text-sm font-semibold text-white bg-blue-600 transition-colors"
                    style="width:calc(100% - 12px)">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                            <rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/>
                        </svg>
                        <span class="truncate">Overview</span>
                    </div>
                </button>
                @foreach($classData as $cd)
                <button onclick="showPanel('{{ $cd['slug'] }}')" id="btn-{{ $cd['slug'] }}"
                    class="nav-btn w-full text-left px-3 py-2 rounded-lg mx-1.5 my-0.5 hover:bg-gray-100 transition-colors"
                    style="width:calc(100% - 12px)">
                    <div class="flex items-center justify-between gap-1">
                        <span class="text-sm font-medium text-gray-700 truncate">{{ $cd['class'] }}</span>
                        <span class="text-xs font-bold shrink-0 px-1.5 py-0.5 rounded
                            {{ $cd['classAvg'] >= 60 ? 'bg-blue-100 text-blue-700' : ($cd['classAvg'] >= 40 ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-600') }}">
                            {{ $cd['classAvg'] }}
                        </span>
                    </div>
                    <div class="text-xs text-gray-400 mt-0.5">
                        {{ $cd['studentCount'] }} students &middot; {{ $cd['passRate'] }}% pass
                    </div>
                </button>
                @endforeach
            </div>
        </div>

        {{-- RIGHT: Detail panels --}}
        <div class="flex-1 overflow-y-auto rounded-xl">

            {{-- ---- OVERVIEW PANEL ---- --}}
            <div id="panel-overview" class="space-y-4">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-bold text-gray-800">Cumulative Class Averages — {{ $session }}</h2>
                            <p class="text-xs text-gray-400 mt-0.5">
                                Based on {{ $hasT3 ? 'all 3 terms' : '1st and 2nd term' }} averages
                            </p>
                        </div>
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
                                     style="width:{{ $maxAvg > 0 ? ($cd['classAvg'] / 100 * 100) : 0 }}%"></div>
                                <span class="absolute inset-y-0 right-2 flex items-center text-xs font-bold text-gray-700">{{ $cd['classAvg'] }}</span>
                            </div>
                            <span class="text-xs text-gray-400 w-16 shrink-0">{{ $cd['studentCount'] }} stdts</span>
                        </div>
                        @endforeach
                    </div>
                </div>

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
                                    <th class="text-center px-4 py-3 font-semibold text-gray-500">T1 Avg</th>
                                    <th class="text-center px-4 py-3 font-semibold text-gray-500">T2 Avg</th>
                                    @if($hasT3)<th class="text-center px-4 py-3 font-semibold text-gray-500">T3 Avg</th>@endif
                                    <th class="text-center px-4 py-3 font-semibold text-gray-500">Cum. Avg</th>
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
                                    <td class="text-center px-4 py-2.5 text-gray-600">{{ $cd['classAvgT1'] }}</td>
                                    <td class="text-center px-4 py-2.5 text-gray-600">{{ $cd['classAvgT2'] }}</td>
                                    @if($hasT3)<td class="text-center px-4 py-2.5 text-gray-600">{{ $cd['classAvgT3'] ?? '—' }}</td>@endif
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
                                        <span class="text-gray-400 text-xs ml-1">({{ $cd['top3'][0]['cumAvg'] }})</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>{{-- /overview --}}

            {{-- ---- PER-CLASS PANELS ---- --}}
            @foreach($classData as $cd)
            <div id="panel-{{ $cd['slug'] }}" class="hidden space-y-3">

                {{-- Class header --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm px-5 py-3 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-gray-800">
                            {{ $cd['class'] }} &mdash; {{ $session }}
                            <span class="ml-2 text-xs font-medium px-2 py-0.5 rounded-full {{ $cd['hasT3'] ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $cd['hasT3'] ? 'All 3 Terms' : '1st + 2nd Term' }}
                            </span>
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">
                            {{ $cd['studentCount'] }} students &nbsp;&middot;&nbsp;
                            Cumulative Avg: <strong>{{ $cd['classAvg'] }}</strong> &nbsp;&middot;&nbsp;
                            Pass rate: <strong>{{ $cd['passRate'] }}%</strong>
                        </p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="text-xs px-2.5 py-1 rounded-full font-semibold
                            {{ $cd['isJSS'] ? 'bg-blue-100 text-blue-700' : 'bg-violet-100 text-violet-700' }}">
                            {{ $cd['isJSS'] ? 'Junior' : 'Senior' }}
                        </span>
                        <a href="{{ route('cumulative.analysis.export', ['session' => $session, 'class' => $cd['class']]) }}"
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
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="flex divide-x divide-gray-100 border-b border-gray-100">
                        <div class="flex-1 px-4 py-3 text-center">
                            <div class="text-xl font-bold text-blue-600">{{ $cd['studentCount'] }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">Students</div>
                        </div>
                        <div class="flex-1 px-4 py-3 text-center">
                            <div class="text-xl font-bold text-violet-600">{{ $cd['classAvg'] }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">Cum. Avg</div>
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
                    <div class="px-4 py-2 flex items-center justify-center gap-6 text-xs text-gray-500">
                        <span>T1 Class Avg: <strong class="text-gray-700">{{ $cd['classAvgT1'] }}</strong></span>
                        <span>T2 Class Avg: <strong class="text-gray-700">{{ $cd['classAvgT2'] }}</strong></span>
                        @if($cd['hasT3'])
                        <span>T3 Class Avg: <strong class="text-gray-700">{{ $cd['classAvgT3'] }}</strong></span>
                        @endif
                        @if($cd['mostImproved'])
                        <span class="text-emerald-600 font-semibold">▲ {{ $cd['mostImproved']['name'] }}
                            ({{ $cd['mostImproved']['change'] > 0 ? '+' : '' }}{{ $cd['mostImproved']['change'] }} most improved)
                        </span>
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
                            <span class="text-xs font-bold text-gray-500">Cum. Avg: {{ $top['cumAvg'] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Tabs --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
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
                    </div>

                    {{-- Students panel --}}
                    <div id="tabpanel-students-{{ $cd['slug'] }}" class="overflow-x-auto">
                        <table class="w-full text-xs whitespace-nowrap">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200 text-gray-500 uppercase tracking-wide">
                                    <th class="text-center px-3 py-2.5 font-semibold w-8">#</th>
                                    <th class="text-left px-4 py-2.5 font-semibold">Student Name</th>
                                    <th class="text-center px-3 py-2.5 font-semibold">Subjs</th>
                                    <th class="text-center px-3 py-2.5 font-semibold">T1 Avg</th>
                                    <th class="text-center px-3 py-2.5 font-semibold">T2 Avg</th>
                                    @if($cd['hasT3'])<th class="text-center px-3 py-2.5 font-semibold">T3 Avg</th>@endif
                                    <th class="text-center px-3 py-2.5 font-semibold">Cum. Avg</th>
                                    <th class="text-center px-3 py-2.5 font-semibold">Passed</th>
                                    <th class="text-center px-3 py-2.5 font-semibold">Failed</th>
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
                                    <td class="text-center px-3 py-2 text-gray-500">{{ $stu['t1'] > 0 ? $stu['t1'] : '—' }}</td>
                                    <td class="text-center px-3 py-2 text-gray-500">{{ $stu['t2'] > 0 ? $stu['t2'] : '—' }}</td>
                                    @if($cd['hasT3'])<td class="text-center px-3 py-2 text-gray-500">{{ $stu['t3'] !== null && $stu['t3'] > 0 ? $stu['t3'] : '—' }}</td>@endif
                                    <td class="text-center px-3 py-2">
                                        <span class="font-bold {{ $stu['cumAvg'] >= 60 ? 'text-blue-700' : ($stu['cumAvg'] >= 40 ? 'text-amber-600' : 'text-red-600') }}">
                                            {{ $stu['cumAvg'] }}
                                        </span>
                                    </td>
                                    <td class="text-center px-3 py-2 text-emerald-600 font-semibold">{{ $stu['passed'] }}</td>
                                    <td class="text-center px-3 py-2 {{ $stu['failed'] > 0 ? 'text-red-500 font-semibold' : 'text-gray-300' }}">
                                        {{ $stu['failed'] > 0 ? $stu['failed'] : '—' }}
                                    </td>
                                    <td class="text-center px-3 py-2 font-semibold">
                                        @if($stu['change'] !== null)
                                        <span class="{{ $stu['change'] > 0 ? 'text-emerald-600' : ($stu['change'] < 0 ? 'text-red-500' : 'text-gray-400') }}">
                                            {{ $stu['change'] > 0 ? '▲' : ($stu['change'] < 0 ? '▼' : '—') }}
                                            {{ $stu['change'] != 0 ? abs($stu['change']) : '' }}
                                        </span>
                                        @else<span class="text-gray-300">—</span>@endif
                                    </td>
                                    <td class="px-3 py-2 text-blue-600 max-w-28 truncate">{{ $stu['best'] }}</td>
                                    <td class="px-3 py-2 text-red-500 max-w-28 truncate">{{ $stu['weakest'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Subjects panel --}}
                    <div id="tabpanel-subjects-{{ $cd['slug'] }}" class="hidden">
                        <div class="px-5 py-2 bg-gray-50 border-b border-gray-100 text-xs text-gray-500">
                            All averages are <strong>cumulative</strong> (mean of available terms per subject) &nbsp;|&nbsp;
                            @if($cd['isJSS'])
                                <span class="text-blue-600 font-semibold">A ≥70</span>&nbsp;
                                <span class="text-green-600 font-semibold">B 60–69</span>&nbsp;
                                <span class="text-teal-600 font-semibold">C 50–59</span>&nbsp;
                                <span class="text-amber-600 font-semibold">P 40–49</span>&nbsp;
                                <span class="text-red-500 font-semibold">F &lt;40</span>
                            @else
                                <span class="text-blue-600 font-semibold">A ≥75</span>&nbsp;
                                <span class="text-green-600 font-semibold">B 65–74</span>&nbsp;
                                <span class="text-teal-600 font-semibold">C 50–64</span>&nbsp;
                                <span class="text-amber-600 font-semibold">P 40–49</span>&nbsp;
                                <span class="text-red-500 font-semibold">F &lt;40</span>
                            @endif
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-xs whitespace-nowrap">
                                <thead>
                                    <tr class="bg-gray-50 border-b border-gray-200 text-gray-500 uppercase tracking-wide">
                                        <th class="text-left px-4 py-2.5 font-semibold">Subject</th>
                                        <th class="text-center px-3 py-2.5 font-semibold">Students</th>
                                        <th class="text-center px-3 py-2.5 font-semibold">Cum. Avg</th>
                                        <th class="text-center px-3 py-2.5 font-semibold">T1 Avg</th>
                                        <th class="text-center px-3 py-2.5 font-semibold">T2 Avg</th>
                                        @if($cd['hasT3'])<th class="text-center px-3 py-2.5 font-semibold">T3 Avg</th>@endif
                                        <th class="text-left px-3 py-2.5 font-semibold">Highest</th>
                                        <th class="text-left px-3 py-2.5 font-semibold">Lowest</th>
                                        <th class="text-center px-3 py-2.5 font-semibold">Pass Rate</th>
                                        <th class="text-center px-3 py-2.5 font-semibold text-blue-600">A</th>
                                        <th class="text-center px-3 py-2.5 font-semibold text-green-600">B</th>
                                        <th class="text-center px-3 py-2.5 font-semibold text-teal-600">C</th>
                                        <th class="text-center px-3 py-2.5 font-semibold text-amber-600">P</th>
                                        <th class="text-center px-3 py-2.5 font-semibold text-red-500">F</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($cd['subjects'] as $subj)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-4 py-2 font-semibold text-gray-800">{{ $subj['subject'] }}</td>
                                        <td class="text-center px-3 py-2 text-gray-600">{{ $subj['students'] }}</td>
                                        <td class="text-center px-3 py-2">
                                            <span class="font-bold {{ $subj['cumAvg'] >= 60 ? 'text-blue-700' : ($subj['cumAvg'] >= 40 ? 'text-amber-600' : 'text-red-600') }}">
                                                {{ $subj['cumAvg'] }}
                                            </span>
                                        </td>
                                        <td class="text-center px-3 py-2 text-gray-500">{{ $subj['t1Avg'] > 0 ? $subj['t1Avg'] : '—' }}</td>
                                        <td class="text-center px-3 py-2 text-gray-500">{{ $subj['t2Avg'] > 0 ? $subj['t2Avg'] : '—' }}</td>
                                        @if($cd['hasT3'])<td class="text-center px-3 py-2 text-gray-500">{{ $subj['t3Avg'] !== null && $subj['t3Avg'] > 0 ? $subj['t3Avg'] : '—' }}</td>@endif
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
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Score spread panel --}}
                    <div id="tabpanel-spread-{{ $cd['slug'] }}" class="hidden p-6">
                        <h3 class="text-sm font-semibold text-gray-700 mb-4">Spread of Cumulative Student Averages</h3>
                        @php $maxSpread = max(array_values($cd['spread'])); @endphp
                        <div class="space-y-2.5 max-w-sm">
                            @foreach($cd['spread'] as $label => $count)
                            <div class="flex items-center gap-3">
                                <span class="text-xs font-medium text-gray-500 w-14 text-right shrink-0">{{ $label }}</span>
                                <div class="flex-1 bg-gray-100 rounded-full h-7 relative overflow-hidden">
                                    @if($count > 0 && $maxSpread > 0)
                                    <div class="h-full rounded-full {{ $label === '<40' ? 'bg-red-400' : ($label === '80+' ? 'bg-blue-500' : 'bg-indigo-400') }}"
                                         style="width:{{ ($count / $maxSpread) * 100 }}%"></div>
                                    @endif
                                    <span class="absolute inset-y-0 left-3 flex items-center text-xs font-bold text-gray-700">
                                        {{ $count > 0 ? $count . ' student' . ($count > 1 ? 's' : '') : '—' }}
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <p class="text-xs text-gray-400 mt-4">Based on cumulative average across all available terms.</p>
                    </div>

                    {{-- Charts panel --}}
                    <div id="tabpanel-charts-{{ $cd['slug'] }}" class="hidden p-5 space-y-6">

                        {{-- Subject Averages --}}
                        <div>
                            <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Subject Averages</h3>
                            <p class="text-xs text-gray-400 mb-3">Pass mark (40) · Credit (50)</p>
                            <div class="space-y-1.5 max-w-2xl">
                                @foreach($cd['subjects'] as $subj)
                                @php $bc = $subj['cumAvg'] >= 60 ? 'bg-blue-500' : ($subj['cumAvg'] >= 40 ? 'bg-amber-400' : 'bg-red-400'); @endphp
                                <div class="flex items-center gap-3">
                                    <span class="text-xs text-gray-600 w-32 text-right shrink-0 truncate">{{ $subj['subject'] }}</span>
                                    <div class="flex-1 relative h-5 bg-gray-100 rounded overflow-hidden">
                                        <div class="{{ $bc }} h-full rounded flex items-center pl-2" style="width:{{ min($subj['cumAvg'],100) }}%">
                                            <span class="text-xs font-bold text-white">{{ $subj['cumAvg'] }}</span>
                                        </div>
                                        <div class="absolute inset-y-0 border-l border-dashed border-gray-400" style="left:40%"></div>
                                        <div class="absolute inset-y-0 border-l border-dashed border-gray-300" style="left:50%"></div>
                                    </div>
                                    <span class="text-xs font-bold w-8 shrink-0 {{ $subj['cumAvg'] >= 60 ? 'text-blue-600' : ($subj['cumAvg'] >= 40 ? 'text-amber-500' : 'text-red-500') }}">{{ $subj['cumAvg'] }}</span>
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
                                @php $tot = max($subj['students'],1); @endphp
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
                            <div class="flex gap-4 text-xs mb-3">
                                <span class="flex items-center gap-1"><span class="inline-block w-3 h-3 rounded bg-blue-500"></span> 1st Term</span>
                                <span class="flex items-center gap-1"><span class="inline-block w-3 h-3 rounded bg-green-600"></span> 2nd Term</span>
                                @if($cd['hasT3'])<span class="flex items-center gap-1"><span class="inline-block w-3 h-3 rounded bg-violet-600"></span> 3rd Term</span>@endif
                            </div>
                            <div class="space-y-3 max-w-2xl">
                                @foreach($cd['subjects'] as $subj)
                                <div class="flex items-start gap-3">
                                    <span class="text-xs text-gray-600 w-32 text-right shrink-0 truncate pt-1">{{ $subj['subject'] }}</span>
                                    <div class="flex-1 space-y-1">
                                        <div class="flex h-4 bg-gray-100 rounded overflow-hidden">
                                            <div class="bg-blue-500 flex items-center pl-1.5" style="width:{{ min($subj['t1Avg'],100) }}%"><span class="text-xs font-bold text-white whitespace-nowrap">{{ $subj['t1Avg'] }}</span></div>
                                        </div>
                                        <div class="flex h-4 bg-gray-100 rounded overflow-hidden">
                                            <div class="bg-green-600 flex items-center pl-1.5" style="width:{{ min($subj['t2Avg'],100) }}%"><span class="text-xs font-bold text-white whitespace-nowrap">{{ $subj['t2Avg'] }}</span></div>
                                        </div>
                                        @if($cd['hasT3'] && $subj['t3Avg'] > 0)
                                        <div class="flex h-4 bg-gray-100 rounded overflow-hidden">
                                            <div class="bg-violet-600 flex items-center pl-1.5" style="width:{{ min($subj['t3Avg'],100) }}%"><span class="text-xs font-bold text-white whitespace-nowrap">{{ $subj['t3Avg'] }}</span></div>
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

                    </div>{{-- /charts panel --}}

                </div>{{-- /tabs card --}}
            </div>{{-- /class panel --}}
            @endforeach

        </div>{{-- /right panel --}}
    </div>{{-- /split layout --}}

    @endif
</div>

<script>
function showPanel(id) {
    document.querySelectorAll('[id^="panel-"]').forEach(el => el.classList.add('hidden'));
    const target = document.getElementById('panel-' + id);
    if (target) target.classList.remove('hidden');

    document.querySelectorAll('.nav-btn').forEach(btn => {
        btn.classList.remove('bg-blue-600', 'text-white');
        btn.classList.add('text-gray-700', 'hover:bg-gray-100');
    });
    const activeBtn = document.getElementById('btn-' + id);
    if (activeBtn) {
        activeBtn.classList.add('bg-blue-600', 'text-white');
        activeBtn.classList.remove('text-gray-700', 'hover:bg-gray-100');
    }
}

function switchTab(slug, tab) {
    ['students', 'subjects', 'spread', 'charts'].forEach(t => {
        const panel = document.getElementById('tabpanel-' + t + '-' + slug);
        const btn   = document.getElementById('tab-' + t + '-' + slug);
        if (!panel || !btn) return;
        panel.classList.add('hidden');
        btn.classList.remove('border-blue-600', 'text-blue-600', 'bg-white');
        btn.classList.add('border-transparent', 'text-gray-500');
    });
    const ap = document.getElementById('tabpanel-' + tab + '-' + slug);
    const ab = document.getElementById('tab-' + tab + '-' + slug);
    if (ap) ap.classList.remove('hidden');
    if (ab) {
        ab.classList.add('border-blue-600', 'text-blue-600', 'bg-white');
        ab.classList.remove('border-transparent', 'text-gray-500');
    }
}
</script>

@include('dashboard.footer')
