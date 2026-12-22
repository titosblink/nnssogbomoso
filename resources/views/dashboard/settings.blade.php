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

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-sm font-semibold text-gray-900 mb-1">Term Settings</h3>
        <p class="text-xs text-gray-400 mb-5">These values appear on all report cards and broadsheets.</p>

        <form action="{{ route('savesettings') }}" method="POST" id="settingsForm">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Current Term</label>
                    <select name="term" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white transition-all">
                        @foreach(['1ST','2ND','3RD'] as $t)
                        <option value="{{ $t }}" {{ $settings['term'] === $t ? 'selected' : '' }}>{{ $t }} Term</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Academic Session</label>
                    <input type="text" name="session" value="{{ $settings['session'] }}" placeholder="e.g. 2025/2026"
                        class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400 transition-all">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Term Ends</label>
                    <input type="text" name="term_ends" value="{{ $settings['term_ends'] }}" placeholder="e.g. 22 Jul 26"
                        class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400 transition-all">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Next Term Begins</label>
                    <input type="text" name="next_term_begins" value="{{ $settings['next_term_begins'] }}" placeholder="e.g. 13 Sep 26"
                        class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400 transition-all">
                </div>

            </div>

            {{-- Item 2: Result Lock --}}
            <div class="mt-4 p-4 bg-amber-50 border border-amber-200 rounded-lg flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-amber-800">Result Lock</p>
                    <p class="text-xs text-amber-600 mt-0.5">When locked, only Admin can enter or modify assessment scores.</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer ml-4 shrink-0">
                    <input type="checkbox" name="term_locked" value="1" class="sr-only peer"
                        {{ ($settings['term_locked'] ?? '0') === '1' ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-amber-400 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-500"></div>
                    <span class="ml-2 text-sm font-medium text-amber-800 peer-checked:text-amber-900">
                        <span class="peer-checked:hidden">Unlocked</span>
                        <span class="hidden peer-checked:inline">Locked</span>
                    </span>
                </label>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-100">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition-colors">
                    Save Settings
                </button>
            </div>
        </form>
    </div>

    <!-- Maintenance: cleanup duplicates -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-sm font-semibold text-gray-900 mb-1">Database Maintenance</h3>
        <p class="text-xs text-gray-400 mb-4">Remove duplicate subject assignments in <code class="bg-gray-100 px-1 rounded">class_user</code> that can cause subjects to appear twice on score entry forms.</p>
        <form action="{{ route('cleanup.duplicates') }}" method="POST"
              onsubmit="return confirm('Remove duplicate subject assignments from class_user? This is safe and cannot be undone but the data will be cleaner.')">
            @csrf
            <button type="submit" class="px-5 py-2 bg-amber-500 text-white rounded-lg text-sm font-semibold hover:bg-amber-600 transition-colors">
                Clean Up Duplicate Assignments
            </button>
        </form>
    </div>

</div>

@push('scripts')
<script>
$(function () {
    var originalTerm    = '{{ $settings["term"] }}';
    var originalSession = '{{ $settings["session"] }}';

    $('#settingsForm').on('submit', function (e) {
        var newTerm    = $('[name="term"]').val();
        var newSession = $('[name="session"]').val();
        var changes    = [];
        if (newTerm    !== originalTerm)    changes.push('Term: ' + originalTerm + ' → ' + newTerm);
        if (newSession !== originalSession) changes.push('Session: ' + originalSession + ' → ' + newSession);
        if (changes.length === 0) return true;
        return confirm('You are about to change:\n\n' + changes.join('\n') + '\n\nThis affects all result entry and report cards across the school.\n\nProceed?');
    });
});
</script>
@endpush

@include('dashboard.footer')
