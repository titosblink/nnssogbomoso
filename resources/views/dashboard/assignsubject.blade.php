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
        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm-1-9a1 1 0 112 0v4a1 1 0 11-2 0V9zm1-5a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"/></svg>
        {{ session('error') }}
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-6 py-4 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <a href="{{ route('teachers') }}" class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/></svg>
                </a>
                <div>
                    <h2 class="text-base font-semibold text-gray-900">{{ $name_of_Teacher }} — Subject Assignments</h2>
                    <p class="text-xs text-gray-500 mt-0.5">For each subject, check all the classes this teacher will handle</p>
                </div>
            </div>
        </div>

        <form action="{{ route('save.subjtoteacher') }}" method="POST">
            @csrf
            <input type="hidden" name="subj_teach" value="{{ $id_of_Teacher }}">

            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($Subjects as $sub)
                    @php
                        $assignedClassIds = $assignedSubjects[$sub->id] ?? [];
                        $hasAnyAssigned   = !empty($assignedClassIds);
                    @endphp
                    <div class="subjectCard rounded-lg border p-4 transition-colors {{ $hasAnyAssigned ? 'border-blue-300 bg-blue-50' : 'border-gray-200 bg-white' }}">

                        {{-- Subject title --}}
                        <p class="text-sm font-semibold text-gray-800 mb-3">{{ $sub->name }}</p>

                        {{-- Class checkboxes --}}
                        <div class="space-y-1.5">
                            @foreach($Classes as $class)
                            @php $isChecked = in_array($class->id, $assignedClassIds); @endphp
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="checkbox"
                                    name="class_ids[{{ $sub->id }}][]"
                                    value="{{ $class->id }}"
                                    data-subject-id="{{ $sub->id }}"
                                    {{ $isChecked ? 'checked' : '' }}
                                    class="classCheckbox w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                <span class="text-xs text-gray-700 group-hover:text-gray-900">{{ $class->name }}</span>
                            </label>
                            @endforeach
                        </div>

                    </div>
                    @endforeach
                </div>

                @if($Subjects->isEmpty())
                <p class="text-sm text-gray-400 text-center py-8">No subjects found. <a href="{{ route('addsubjects') }}" class="text-blue-500 hover:underline">Add subjects</a> first.</p>
                @endif
            </div>

            @if($Subjects->isNotEmpty())
            <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
                <p class="text-xs text-gray-400">
                    <span id="checkedCount">{{ count($assignedSubjects) }}</span> of {{ $Subjects->count() }} subjects have classes assigned
                </p>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Save Subject List
                </button>
            </div>
            @endif
        </form>
    </div>
</div>

@push('scripts')
<script>
$(function () {
    function updateCount() {
        var subjectsWithClasses = new Set();
        $('.classCheckbox:checked').each(function () {
            subjectsWithClasses.add($(this).data('subject-id'));
        });
        $('#checkedCount').text(subjectsWithClasses.size);
    }

    $('.classCheckbox').on('change', function () {
        var subjectId = $(this).data('subject-id');
        var $card = $(this).closest('.subjectCard');
        var anyChecked = $('.classCheckbox[data-subject-id="' + subjectId + '"]:checked').length > 0;

        if (anyChecked) {
            $card.removeClass('border-gray-200 bg-white').addClass('border-blue-300 bg-blue-50');
        } else {
            $card.removeClass('border-blue-300 bg-blue-50').addClass('border-gray-200 bg-white');
        }
        updateCount();
    });
});
</script>
@endpush

@include('dashboard.footer')
