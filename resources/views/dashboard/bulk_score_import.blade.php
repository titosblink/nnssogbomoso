@include('dashboard.header')
@include('dashboard.sidebar')
@include('dashboard.topbar')

<div>
    <div class="mb-5">
        <h1 class="text-xl font-bold text-gray-800">Bulk Score Import</h1>
        <p class="text-xs text-gray-500 mt-0.5">Upload an Excel/CSV file to import scores for multiple students at once.</p>
    </div>

    @if(session('success'))
    <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg text-sm font-medium">
        {{ session('success') }}
    </div>
    @endif
    @if(session('import_errors') && count(session('import_errors')))
    <div class="mb-4 p-4 bg-amber-50 border border-amber-200 text-amber-700 rounded-lg text-sm">
        <p class="font-semibold mb-1">Some rows were skipped:</p>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach(session('import_errors') as $err)
            <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Template download --}}
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-5 flex items-center justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-blue-800">Download Template</p>
            <p class="text-xs text-blue-600 mt-0.5">Use this CSV template to prepare your scores file. Required columns: <code>student_id, subject, ca1, ca2, exam</code></p>
        </div>
        <a href="{{ route('score.template') }}"
            class="shrink-0 inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-2 rounded-lg transition-colors">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
            </svg>
            Download Template
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <div class="mb-4 p-3 bg-amber-50 border border-amber-200 rounded-lg text-xs text-amber-700">
            <strong>Current settings:</strong> Session <strong>{{ $session }}</strong> &middot; Term <strong>{{ $term }}</strong>.
            Scores will be imported against these settings. Change them in <a href="{{ route('settings') }}" class="underline">Term Settings</a> if needed.
        </div>

        <form action="{{ route('bulk.score.import.post') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Score File <span class="text-red-500">*</span></label>
                <input type="file" name="score_file" required accept=".xlsx,.csv"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700">
                <p class="text-xs text-gray-400 mt-1">Accepted: XLSX, CSV. Max 10MB. Scores: CA1 max 20, CA2 max 20, Exam max 60.</p>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm transition-colors">
                Import Scores
            </button>
        </form>
    </div>

    <div class="mt-5 bg-gray-50 rounded-xl border border-gray-200 p-4">
        <p class="text-xs font-semibold text-gray-600 mb-2">Expected columns in your file:</p>
        <table class="text-xs w-full">
            <thead><tr class="bg-gray-200">
                <th class="text-left px-3 py-1.5">Column</th>
                <th class="text-left px-3 py-1.5">Description</th>
                <th class="text-left px-3 py-1.5">Example</th>
            </tr></thead>
            <tbody class="divide-y divide-gray-200">
                <tr><td class="px-3 py-1.5 font-mono">student_id</td><td class="px-3 py-1.5">Student registration number</td><td class="px-3 py-1.5">NNSS/001/2025</td></tr>
                <tr><td class="px-3 py-1.5 font-mono">subject</td><td class="px-3 py-1.5">Exact subject name as in system</td><td class="px-3 py-1.5">Mathematics</td></tr>
                <tr><td class="px-3 py-1.5 font-mono">ca1</td><td class="px-3 py-1.5">First CA score (max 20)</td><td class="px-3 py-1.5">15</td></tr>
                <tr><td class="px-3 py-1.5 font-mono">ca2</td><td class="px-3 py-1.5">Second CA score (max 20)</td><td class="px-3 py-1.5">18</td></tr>
                <tr><td class="px-3 py-1.5 font-mono">exam</td><td class="px-3 py-1.5">Exam score (max 60)</td><td class="px-3 py-1.5">52</td></tr>
            </tbody>
        </table>
    </div>
</div>

@include('dashboard.footer')
