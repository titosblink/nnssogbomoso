@include('dashboard.header')
@include('dashboard.sidebar')
@include('dashboard.topbar')

<div class="space-y-4">

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center gap-2 text-sm">
        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center gap-2 text-sm">
        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
        {{ session('error') }}
    </div>
    @endif

    {{-- Student Header Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <img src="{{ $ppt ? asset('passport/' . $ppt) : asset('assets/img/passport.jpeg') }}"
                alt="Student Photo" class="w-20 h-20 rounded-xl object-cover border-2 border-gray-100 shrink-0">
            <div class="flex-1 min-w-0">
                <h2 class="text-lg font-bold text-gray-900">{{ $fullname }}</h2>
                <p class="text-sm text-gray-500 mt-0.5">Registration No: <span class="font-mono font-semibold text-gray-700">{{ $studid }}</span></p>
                <div class="flex items-center gap-2 mt-1 flex-wrap">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">{{ $clas }}</span>
                    @if($Students->gender)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">{{ $Students->gender }}</span>
                    @endif
                    @if($Students->house)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700">{{ $Students->house }}</span>
                    @endif
                </div>
            </div>
            <a href="javascript:history.back()" class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-200 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Back
            </a>
        </div>
    </div>

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Current Term</p>
            <p class="text-xl font-bold text-gray-900 mt-1">{{ $term }}</p>
            <p class="text-xs text-gray-400 mt-0.5">{{ $session }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Subjects Sat</p>
            <p class="text-xl font-bold text-blue-600 mt-1">{{ $subjectCount }}</p>
            <p class="text-xs text-gray-400 mt-0.5">this term</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Average Score</p>
            <p class="text-xl font-bold {{ $average >= 50 ? 'text-green-600' : 'text-red-500' }} mt-1">{{ $average }}%</p>
            <p class="text-xs text-gray-400 mt-0.5">across subjects</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Result Status</p>
            @if($subjectCount > 0)
            <p class="text-xl font-bold text-green-600 mt-1">Available</p>
            @else
            <p class="text-xl font-bold text-gray-400 mt-1">Pending</p>
            @endif
            <p class="text-xs text-gray-400 mt-0.5">{{ $subjectCount > 0 ? $subjectCount . ' subject(s)' : 'no scores yet' }}</p>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Quick Actions</h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <a href="{{ route('studentdata', $id) }}" class="flex flex-col items-center gap-2 p-4 bg-blue-50 rounded-xl hover:bg-blue-100 transition-colors group">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <span class="text-xs font-semibold text-blue-800 text-center">Student Data</span>
            </a>

            <a href="{{ route('psychometer', $id) }}" class="flex flex-col items-center gap-2 p-4 bg-violet-50 rounded-xl hover:bg-violet-100 transition-colors group">
                <div class="w-10 h-10 bg-violet-600 rounded-xl flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <span class="text-xs font-semibold text-violet-800 text-center">Psychomotor</span>
            </a>

            <a href="{{ route('uploadpassport', $id) }}" class="flex flex-col items-center gap-2 p-4 bg-emerald-50 rounded-xl hover:bg-emerald-100 transition-colors group">
                <div class="w-10 h-10 bg-emerald-600 rounded-xl flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <span class="text-xs font-semibold text-emerald-800 text-center">Upload Photo</span>
            </a>

            <a href="{{ route('viewresult', $id) }}" target="_blank" class="flex flex-col items-center gap-2 p-4 bg-orange-50 rounded-xl hover:bg-orange-100 transition-colors group">
                <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <span class="text-xs font-semibold text-orange-800 text-center">View Result</span>
            </a>
        </div>
    </div>

    {{-- Result Summary Table --}}
    @if($results->where('exam', '>', 0)->count() > 0)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-semibold text-gray-900">Result Summary</h3>
                <p class="text-xs text-gray-400 mt-0.5">{{ $term }} Term &mdash; {{ $session }} Session</p>
            </div>
            <a href="{{ route('viewresult', $id) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-orange-50 text-orange-600 rounded-lg text-xs font-semibold hover:bg-orange-100 transition-colors">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/></svg>
                Full Result
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Subject</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">1st Test</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">2nd Test</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Exam</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Grade</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Remark</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($results->where('exam', '>', 0) as $result)
                    @php
                        $total = $result->total ?? 0;
                        $colorClass = $total >= 70 ? 'text-green-600' : ($total >= 50 ? 'text-blue-600' : ($total >= 40 ? 'text-amber-600' : 'text-red-500'));
                    @endphp
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $result->subject }}</td>
                        <td class="px-4 py-3 text-center text-gray-600">{{ $result->firsttest ?? 0 }}</td>
                        <td class="px-4 py-3 text-center text-gray-600">{{ $result->secondtest ?? 0 }}</td>
                        <td class="px-4 py-3 text-center text-gray-600">{{ $result->exam ?? 0 }}</td>
                        <td class="px-4 py-3 text-center font-bold {{ $colorClass }}">{{ $total }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold {{ $total >= 50 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $result->grade ?? '—' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-600 text-xs">{{ $result->remark ?? '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50 border-t border-gray-200">
                    <tr>
                        <td class="px-4 py-3 text-xs font-semibold text-gray-600" colspan="4">Average Score</td>
                        <td class="px-4 py-3 text-center font-bold {{ $average >= 50 ? 'text-green-600' : 'text-red-500' }}">{{ $average }}%</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    @endif

    {{-- Psychomotor Status Card --}}
    @if($psycho)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-semibold text-gray-900">Psychomotor & Affective Summary</h3>
                <p class="text-xs text-gray-400 mt-0.5">Ratings: 5 = Excellent &nbsp;|&nbsp; 4 = Very Good &nbsp;|&nbsp; 3 = Good &nbsp;|&nbsp; 2 = Fair &nbsp;|&nbsp; 1 = Poor</p>
            </div>
            <a href="{{ route('psychometer', $id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-violet-50 text-violet-600 rounded-lg text-xs font-semibold hover:bg-violet-100 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit
            </a>
        </div>
        <div class="p-6">
            {{-- Attendance row --}}
            <div class="flex items-center gap-6 mb-4 pb-4 border-b border-gray-100">
                <div class="text-center">
                    <p class="text-xs text-gray-500">Days Opened</p>
                    <p class="text-lg font-bold text-gray-800">90</p>
                </div>
                <div class="text-center">
                    <p class="text-xs text-gray-500">Days Present</p>
                    <p class="text-lg font-bold text-blue-600">90</p>
                </div>
                <div class="text-center">
                    <p class="text-xs text-gray-500">Days Absent</p>
                    @php
                        $absent = ($psycho->days_opened ?? 0) - ($psycho->attendance ?? 0);
                    @endphp
                    <p class="text-lg font-bold {{ $absent > 0 ? 'text-red-500' : 'text-green-600' }}">0</p>
                </div>
                @if($psycho->classteacher_comment)
                <div class="flex-1 ml-4">
                    <p class="text-xs text-gray-500 mb-1">Class Teacher's Comment</p>
                    <p class="text-sm text-gray-700 italic">"{{ $psycho->classteacher_comment }}"</p>
                </div>
                @endif
            </div>

            {{-- Trait grid --}}
            @php
            $traitGroups = [
                'Affective' => [
                    'Punctuality' => $psycho->punctuality ?? null,
                    'Leadership'  => $psycho->leadership ?? null,
                    'Demeanor'    => $psycho->demeanor ?? null,
                    'Honesty'     => $psycho->honesty ?? null,
                    'Friendliness'=> $psycho->friendliness ?? null,
                    'Obedience'   => $psycho->obedience ?? null,
                    'Cooperation' => $psycho->cooperation ?? null,
                    'Self-Control'=> $psycho->selfcontrol ?? null,
                    'Attentiveness'=> $psycho->attentiveness ?? null,
                    'Initiative'  => $psycho->initiative ?? null,
                    'Organisation'=> $psycho->organisation ?? null,
                    'Perseverance'=> $psycho->perseverance ?? null,
                    'Neatness'    => $psycho->neatness ?? null,
                ],
                'Psychomotor' => [
                    'Fluency'   => $psycho->fluency ?? null,
                    'Sports'    => $psycho->sports ?? null,
                    'Cultural'  => $psycho->cultural ?? null,
                    'Technical' => $psycho->technical ?? null,
                    'Labour'    => $psycho->labour ?? null,
                ],
            ];
            $ratingColors = [5=>'bg-green-100 text-green-700', 4=>'bg-blue-100 text-blue-700', 3=>'bg-yellow-100 text-yellow-700', 2=>'bg-orange-100 text-orange-700', 1=>'bg-red-100 text-red-700'];
            @endphp

            @foreach($traitGroups as $groupName => $traits)
            <div class="mb-4">
                <h4 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">{{ $groupName }}</h4>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2">
                    @foreach($traits as $traitName => $val)
                    <div class="flex items-center justify-between px-3 py-2 rounded-lg bg-gray-50 border border-gray-100">
                        <span class="text-xs text-gray-600">{{ $traitName }}</span>
                        @if($val !== null)
                        <span class="ml-2 inline-flex items-center justify-center w-6 h-6 rounded-full text-xs font-bold {{ $ratingColors[$val] ?? 'bg-gray-200 text-gray-600' }}">{{ $val }}</span>
                        @else
                        <span class="ml-2 text-xs text-gray-300">—</span>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
        <div class="w-12 h-12 bg-violet-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <svg class="w-6 h-6 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
        </div>
        <p class="text-sm text-gray-500 font-medium">No psychomotor record yet</p>
        <a href="{{ route('psychometer', $id) }}" class="inline-flex items-center gap-1.5 mt-3 px-4 py-2 bg-violet-600 text-white rounded-lg text-xs font-semibold hover:bg-violet-700 transition-colors">
            Add Psychomotor Record
        </a>
    </div>
    @endif

</div>

@include('dashboard.footer')
