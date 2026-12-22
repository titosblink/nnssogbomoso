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

    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-6 py-4 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <a href="{{ route('classes') }}" class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/></svg>
                </a>
                <div>
                    <h2 class="text-base font-semibold text-gray-900">{{ $class->name }} — Subject Assignments</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Check subjects that {{ $class->name }} students should be assessed on</p>
                </div>
            </div>
        </div>

        <form action="{{ route('saveclassubjects', $class->id) }}" method="POST">
            @csrf
            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($allSubjects as $subject)
                    @php $isAssigned = in_array(strtolower(trim($subject->name)), $assigned); @endphp
                    <label class="flex items-center gap-3 p-3 rounded-lg border {{ $isAssigned ? 'border-blue-300 bg-blue-50' : 'border-gray-200 bg-white hover:bg-gray-50' }} cursor-pointer transition-colors">
                        <input type="checkbox" name="subjects[]" value="{{ $subject->name }}"
                            {{ $isAssigned ? 'checked' : '' }}
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="text-sm font-medium text-gray-800">{{ $subject->name }}</span>
                    </label>
                    @endforeach
                </div>

                @if($allSubjects->isEmpty())
                <p class="text-sm text-gray-400 text-center py-8">No subjects found. <a href="{{ route('addsubjects') }}" class="text-blue-500 hover:underline">Add subjects</a> first.</p>
                @endif
            </div>

            @if($allSubjects->isNotEmpty())
            <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
                <p class="text-xs text-gray-400">
                    <span id="checkedCount">{{ count($assigned) }}</span> of {{ $allSubjects->count() }} subjects selected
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
        $('#checkedCount').text($('input[name="subjects[]"]:checked').length);
    }
    $('input[name="subjects[]"]').on('change', function () {
        var $label = $(this).closest('label');
        if ($(this).is(':checked')) {
            $label.removeClass('border-gray-200 bg-white hover:bg-gray-50').addClass('border-blue-300 bg-blue-50');
        } else {
            $label.removeClass('border-blue-300 bg-blue-50').addClass('border-gray-200 bg-white hover:bg-gray-50');
        }
        updateCount();
    });
});
</script>
@endpush

@include('dashboard.footer')
