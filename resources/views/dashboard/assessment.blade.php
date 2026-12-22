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

    <!-- Student Header -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <img src="{{ $ppt ? asset('passport/' . $ppt) : asset('assets/img/passport.jpeg') }}"
                alt="Student Photo" class="w-16 h-16 rounded-xl object-cover border-2 border-gray-100 shrink-0">
            <div class="flex-1">
                <h2 class="text-base font-bold text-gray-900">{{ $fullname }}</h2>
                <p class="text-xs text-gray-500 mt-0.5">Reg No: <span class="font-mono font-semibold text-gray-700">{{ $studid }}</span></p>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 mt-1">{{ $clas }}</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 mt-1 ml-1">{{ $term }} Term</span>
            </div>
            <button onclick="javascript:history.back()" class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-200 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Back
            </button>
        </div>
    </div>

    @if($term_locked && Auth::user()->status !== 'Admin')
    <div class="flex items-center gap-3 px-4 py-3 bg-amber-50 border border-amber-300 rounded-xl text-sm text-amber-800 font-medium">
        <svg class="w-5 h-5 shrink-0 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
        Results are currently <strong class="ml-1">locked</strong>. Score entry is disabled until the Admin unlocks results.
    </div>
    @endif

    <!-- Assessment Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-900">Enter Assessment Scores — {{ $term }} Term</h3>
            <p class="text-xs text-gray-400 mt-0.5">
                @if($term === '3RD')
                    1st &amp; 2nd Term totals are read-only carry-overs. Enter 3rd Term scores (1st Test /20, 2nd Test /20, Exam /60).
                @else
                    1st Test max 20 &nbsp;|&nbsp; 2nd Test max 20 &nbsp;|&nbsp; Exam max 60 &nbsp;|&nbsp; Total = 100
                @endif
            </p>
        </div>

        <form action="{{ route('storesassessment') }}" method="POST" class="p-6">
            @csrf
            <input name="idi" value="{{ $id }}" type="hidden">

            <div class="overflow-x-auto">
                <table class="w-full text-xs {{ $term === '3RD' ? 'min-w-[900px]' : 'min-w-[700px]' }}">
                    <thead>
                        <tr class="border-b border-gray-100">
                            <th class="pb-2.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-40">Subject</th>
                            @if($term === '3RD')
                            <th class="pb-2.5 px-2 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider">1st Term</th>
                            <th class="pb-2.5 px-2 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider">2nd Term</th>
                            @endif
                            <th class="pb-2.5 px-2 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">1st Test <span class="text-gray-400 normal-case font-normal">/20</span></th>
                            <th class="pb-2.5 px-2 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">2nd Test <span class="text-gray-400 normal-case font-normal">/20</span></th>
                            <th class="pb-2.5 px-2 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Exam <span class="text-gray-400 normal-case font-normal">/60</span></th>
                            <th class="pb-2.5 px-2 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider">Subj Pos</th>
                            <th class="pb-2.5 px-2 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider">Class Ave</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($Classuser as $cu)
                            @php $rec = $existingAssessments[$cu->subject] ?? null; @endphp
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="py-2 pr-2">
                                    <input type="hidden" name="subject[]" value="{{ $cu->subject }}">
                                    <span class="font-medium text-gray-800 text-xs">{{ $cu->subject }}</span>
                                </td>

                                @if($term === '3RD')
                                {{-- Read-only carry-overs --}}
                                <td class="py-2 px-1 text-center text-xs text-gray-500 font-mono">
                                    {{ $rec->firstterm ?? '—' }}
                                </td>
                                <td class="py-2 px-1 text-center text-xs text-gray-500 font-mono">
                                    {{ $rec->secondterm ?? '—' }}
                                </td>
                                @endif

                                <td class="py-2 px-1">
                                    <input type="number" name="firsttest[]" min="0" max="20"
                                        value="{{ $rec->firsttest ?? '' }}" placeholder="–"
                                        class="w-14 px-2 py-1.5 border border-gray-200 rounded-md text-xs text-center focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-transparent">
                                </td>
                                <td class="py-2 px-1">
                                    <input type="number" name="secondtest[]" min="0" max="20"
                                        value="{{ $rec->secondtest ?? '' }}" placeholder="–"
                                        class="w-14 px-2 py-1.5 border border-gray-200 rounded-md text-xs text-center focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-transparent">
                                </td>
                                <td class="py-2 px-1">
                                    <input type="number" name="exams[]" min="0" max="60"
                                        value="{{ $rec->exam ?? '' }}" placeholder="–"
                                        class="w-14 px-2 py-1.5 border border-gray-200 rounded-md text-xs text-center focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-transparent">
                                </td>
                                <td class="py-2 px-1 text-center text-xs text-gray-400 font-mono">
                                    {{ $rec->sbjposi ?? '—' }}
                                </td>
                                <td class="py-2 px-1 text-center text-xs text-gray-400 font-mono">
                                    {{ $rec->classave ? number_format($rec->classave, 1) : '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-100">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition-colors">
                    Save Assessment
                </button>
            </div>
        </form>
    </div>

</div>

@include('dashboard.footer')
