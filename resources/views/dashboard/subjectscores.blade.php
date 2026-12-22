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

    @if($term_locked && Auth::user()->status !== 'Admin')
    <div class="flex items-center gap-3 px-4 py-3 bg-amber-50 border border-amber-300 rounded-xl text-sm text-amber-800 font-medium">
        <svg class="w-5 h-5 shrink-0 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
        Results are currently <strong class="ml-1">locked</strong>. Score entry is disabled until the Admin unlocks results.
    </div>
    @endif

    <!-- Header card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="flex-1">
                <h2 class="text-base font-bold text-gray-900">{{ $subject->name }}</h2>
                <div class="flex flex-wrap items-center gap-2 mt-1">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">{{ $class->name }}</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700">{{ $term }} Term</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">{{ $session }}</span>
                    <span class="text-xs text-gray-400">{{ $students->count() }} student{{ $students->count() != 1 ? 's' : '' }}</span>
                </div>
            </div>
            <a href="{{ route('studentassessment') }}" class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-200 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Back
            </a>
        </div>
    </div>

    <!-- Score entry form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-900">Enter Scores — {{ $subject->name }} ({{ $class->name }})</h3>
            <p class="text-xs text-gray-400 mt-0.5">
                @if($term === '3RD')
                    1st &amp; 2nd Term totals shown for reference. Enter 3rd Term scores: 1st Test /15 &nbsp;|&nbsp; 2nd Test /15 &nbsp;|&nbsp; Exam /70.
                @else
                    1st Test max 15 &nbsp;|&nbsp; 2nd Test max 15 &nbsp;|&nbsp; Exam max 70. Total is calculated automatically.
                @endif
            </p>
        </div>

        <form action="{{ route('savesubjectscores') }}" method="POST">
            @csrf
            <input type="hidden" name="subject_name" value="{{ $subject->name }}">
            <input type="hidden" name="class_id"     value="{{ $class->id }}">

            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[640px]">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-8">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Student Name</th>
                            @if($term === '3RD')
                            <th class="px-3 py-3 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider">1st Term</th>
                            <th class="px-3 py-3 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider">2nd Term</th>
                            @endif
                            <th class="px-3 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">1st Test <span class="normal-case font-normal text-gray-400">/15</span></th>
                            <th class="px-3 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">2nd Test <span class="normal-case font-normal text-gray-400">/15</span></th>
                            <th class="px-3 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Exam <span class="normal-case font-normal text-gray-400">/70</span></th>
                            <th class="px-3 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($students as $i => $student)
                            @php $rec = $existingAssessments[$student->id] ?? null; @endphp
                            <tr class="score-row hover:bg-gray-50/50 transition-colors">
                                <td class="px-4 py-2.5 text-xs text-gray-400">{{ $i + 1 }}</td>
                                <td class="px-4 py-2.5">
                                    <input type="hidden" name="student_ids[]" value="{{ $student->id }}">
                                    <span class="font-medium text-gray-800 text-xs">{{ $student->surname }} {{ $student->othername }}</span>
                                    <span class="text-gray-400 font-mono text-xs ml-1">({{ $student->studentid }})</span>
                                </td>

                                @if($term === '3RD')
                                <td class="px-3 py-2.5 text-center text-xs text-gray-500 font-mono">{{ $rec->firstterm ?? '—' }}</td>
                                <td class="px-3 py-2.5 text-center text-xs text-gray-500 font-mono">{{ $rec->secondterm ?? '—' }}</td>
                                @endif

                                <td class="px-3 py-2.5 text-center">
                                    <input type="number" name="firsttest[]" min="0" max="15"
                                        value="{{ $rec->firsttest ?? '' }}"
                                        placeholder="—"
                                        class="score-input w-14 px-2 py-1.5 border border-gray-200 rounded-md text-xs text-center focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-transparent">
                                </td>
                                <td class="px-3 py-2.5 text-center">
                                    <input type="number" name="secondtest[]" min="0" max="15"
                                        value="{{ $rec->secondtest ?? '' }}"
                                        placeholder="—"
                                        class="score-input w-14 px-2 py-1.5 border border-gray-200 rounded-md text-xs text-center focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-transparent">
                                </td>
                                <td class="px-3 py-2.5 text-center">
                                    <input type="number" name="exams[]" min="0" max="70"
                                        value="{{ $rec->exam ?? '' }}"
                                        placeholder="—"
                                        class="score-input w-14 px-2 py-1.5 border border-gray-200 rounded-md text-xs text-center focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-transparent">
                                </td>
                                <td class="px-3 py-2.5 text-center">
                                    <span class="total-display text-xs font-semibold text-gray-700">
                                        @if($rec && ($rec->firsttest || $rec->secondtest || $rec->exam))
                                            {{ (int)$rec->firsttest + (int)$rec->secondtest + (int)$rec->exam }}
                                        @else
                                            —
                                        @endif
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $term === '3RD' ? 8 : 6 }}" class="px-4 py-12 text-center text-gray-400 text-sm">
                                    No students enrolled in {{ $class->name }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($students->count() > 0)
            <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
                <p class="text-xs text-gray-400">Blank fields will not overwrite existing scores.</p>
                <button type="submit"
                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Save All Scores
                </button>
            </div>
            @endif
        </form>
    </div>

</div>

@push('scripts')
<script>
$(function () {
    function recalcRow($row) {
        const inputs = $row.find('.score-input');
        const ft = parseInt($(inputs[0]).val()) || 0;
        const st = parseInt($(inputs[1]).val()) || 0;
        const ex = parseInt($(inputs[2]).val()) || 0;
        const hasAny = $(inputs[0]).val() !== '' || $(inputs[1]).val() !== '' || $(inputs[2]).val() !== '';
        $row.find('.total-display').text(hasAny ? (ft + st + ex) : '—');
    }

    // Init totals on page load
    $('.score-row').each(function () { recalcRow($(this)); });

    // Recalc on any score input change
    $(document).on('input', '.score-input', function () {
        recalcRow($(this).closest('.score-row'));
    });
});
</script>
@endpush

@include('dashboard.footer')
