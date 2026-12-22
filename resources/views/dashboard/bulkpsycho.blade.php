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

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="flex-1">
                <h2 class="text-base font-bold text-gray-900">Bulk Psychomotor Entry</h2>
                <div class="flex items-center gap-2 mt-1">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">{{ $class->name }}</span>
                    <span class="text-xs text-gray-400">{{ $students->count() }} students</span>
                </div>
            </div>
            <a href="javascript:history.back()" class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-200 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Back
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="flex-1">
                <h3 class="text-sm font-semibold text-gray-900">Rate each student 1–5 per trait</h3>
                <p class="text-xs text-gray-400 mt-0.5">5 = Excellent &nbsp;|&nbsp; 4 = Very Good &nbsp;|&nbsp; 3 = Good &nbsp;|&nbsp; 2 = Fair &nbsp;|&nbsp; 1 = Poor &nbsp;|&nbsp; Blank = skip</p>
            </div>
            <div class="flex items-center gap-2">
                <label class="text-xs font-medium text-gray-600">Days School Opened:</label>
                <input type="number" name="days_opened_global" id="daysOpened" min="1" max="200"
                    value="{{ $existing->first()->days_opened ?? '' }}"
                    class="w-20 px-2 py-1.5 border border-gray-200 rounded-md text-xs text-center focus:outline-none focus:ring-1 focus:ring-blue-500"
                    placeholder="e.g. 65">
            </div>
        </div>

        <form action="{{ route('savebulkpsycho') }}" method="POST">
            @csrf
            <input type="hidden" name="class_id" value="{{ $class->id }}">
            <input type="hidden" name="days_opened_global" id="daysOpenedHidden" value="">

            @php
            $traits = [
                'punctuality' => 'Punc.', 'leadership' => 'Lead.', 'demeanor' => 'Demean.',
                'honesty' => 'Honest', 'friendliness' => 'Friend.', 'obedience' => 'Obey',
                'cooperation' => 'Coop.', 'selfcontrol' => 'Self-Ctrl', 'attentiveness' => 'Atten.',
                'initiative' => 'Initiat.', 'organisation' => 'Organ.', 'perseverance' => 'Persev.',
                'fluency' => 'Fluency', 'sports' => 'Sports', 'cultural' => 'Cultural',
                'technical' => 'Tech.', 'labour' => 'Labour', 'neatness' => 'Neatness',
            ];
            @endphp

            <div class="overflow-x-auto">
                <table class="w-full text-xs" style="min-width: 1400px;">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-3 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase sticky left-0 bg-gray-50">#</th>
                            <th class="px-3 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase sticky left-8 bg-gray-50 min-w-[140px]">Student</th>
                            @foreach($traits as $key => $label)
                            <th class="px-1 py-2.5 text-center text-xs font-semibold text-gray-500 uppercase w-14">{{ $label }}</th>
                            @endforeach
                            <th class="px-2 py-2.5 text-center text-xs font-semibold text-gray-500 uppercase w-16">Attend.</th>
                            <th class="px-2 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase min-w-[160px]">Class Teacher Comment</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($students as $i => $student)
                        @php $rec = $existing[$student->id] ?? null; @endphp
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-3 py-2 text-gray-400 sticky left-0 bg-white">{{ $i + 1 }}</td>
                            <td class="px-3 py-2 font-medium text-gray-800 sticky left-8 bg-white">
                                <input type="hidden" name="student_ids[]" value="{{ $student->id }}">
                                {{ $student->surname }} {{ $student->othername }}
                                <div class="text-gray-400 font-normal font-mono">{{ $student->studentid }}</div>
                            </td>
                            @foreach($traits as $key => $label)
                            <td class="px-1 py-2 text-center">
                                <input type="number" name="{{ $key }}[{{ $student->id }}]" min="1" max="5"
                                    value="{{ $rec->$key ?? '' }}" placeholder="–"
                                    class="w-12 px-1 py-1 border border-gray-200 rounded text-xs text-center focus:outline-none focus:ring-1 focus:ring-violet-500">
                            </td>
                            @endforeach
                            <td class="px-1 py-2 text-center">
                                <input type="number" name="attendance[{{ $student->id }}]" min="0" max="200"
                                    value="{{ $rec->attendance ?? '' }}" placeholder="–"
                                    class="w-14 px-1 py-1 border border-gray-200 rounded text-xs text-center focus:outline-none focus:ring-1 focus:ring-violet-500">
                            </td>
                            <td class="px-2 py-2">
                                <input type="text" name="classteacher_comment[{{ $student->id }}]"
                                    value="{{ $rec->classteacher_comment ?? '' }}" placeholder="Comment..."
                                    class="w-full px-2 py-1 border border-gray-200 rounded text-xs focus:outline-none focus:ring-1 focus:ring-violet-500">
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="{{ count($traits) + 4 }}" class="px-4 py-12 text-center text-gray-400">No students in {{ $class->name }}.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($students->count() > 0)
            <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
                <p class="text-xs text-gray-400">Blank fields will not overwrite existing values.</p>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 bg-violet-600 text-white rounded-lg text-sm font-semibold hover:bg-violet-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Save All Records
                </button>
            </div>
            @endif
        </form>
    </div>
</div>

@push('scripts')
<script>
$(function () {
    // Sync the days_opened field into the hidden form input on submit
    $('form').on('submit', function () {
        $('#daysOpenedHidden').val($('#daysOpened').val());
    });
});
</script>
@endpush

@include('dashboard.footer')
