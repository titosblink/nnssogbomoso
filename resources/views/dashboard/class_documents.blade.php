@include('dashboard.header')
@include('dashboard.sidebar')
@include('dashboard.topbar')

<div>

    <!-- Page Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Class Documents</h1>
            <p class="text-sm text-gray-500 mt-1">Manage invoices, assignments and newsletters for each class</p>
        </div>
        <a href="{{ route('upload.document.form') }}"
           class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="17 8 12 3 7 8"/>
                <line x1="12" y1="3" x2="12" y2="15"/>
            </svg>
            Upload Document
        </a>
    </div>

    @if(session('success'))
    <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
        {{ session('error') }}
    </div>
    @endif

    <!-- Filter Bar -->
    <form method="GET" action="{{ route('class.documents') }}"
          class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-5 flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[160px]">
            <label class="block text-xs font-semibold text-gray-500 mb-1">Class</label>
            <select name="filter_class"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Classes</option>
                @foreach($classes as $cls)
                <option value="{{ $cls->name }}" {{ $filterClass === $cls->name ? 'selected' : '' }}>{{ $cls->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="min-w-[130px]">
            <label class="block text-xs font-semibold text-gray-500 mb-1">Term</label>
            <select name="filter_term"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Terms</option>
                <option value="1ST" {{ $filterTerm === '1ST' ? 'selected' : '' }}>1st Term</option>
                <option value="2ND" {{ $filterTerm === '2ND' ? 'selected' : '' }}>2nd Term</option>
                <option value="3RD" {{ $filterTerm === '3RD' ? 'selected' : '' }}>3rd Term</option>
            </select>
        </div>
        @if($allSessions->isNotEmpty())
        <div class="min-w-[150px]">
            <label class="block text-xs font-semibold text-gray-500 mb-1">Session</label>
            <select name="filter_session"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Sessions</option>
                @foreach($allSessions as $sess)
                <option value="{{ $sess }}" {{ $filterSession === $sess ? 'selected' : '' }}>{{ $sess }}</option>
                @endforeach
            </select>
        </div>
        @endif
        <div class="flex gap-2">
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                Filter
            </button>
            @if($filterClass || $filterTerm || $filterSession)
            <a href="{{ route('class.documents') }}"
               class="border border-gray-300 hover:bg-gray-50 text-gray-600 px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                Clear
            </a>
            @endif
        </div>
    </form>

    <!-- Documents Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @if($documents->isEmpty())
        <div class="text-center py-16 text-gray-400">
            <svg class="w-12 h-12 mx-auto mb-3 opacity-40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
            </svg>
            <p class="text-sm font-medium">
                {{ ($filterClass || $filterTerm || $filterSession) ? 'No documents match the selected filters.' : 'No documents uploaded yet.' }}
            </p>
            @if(!$filterClass && !$filterTerm && !$filterSession)
            <a href="{{ route('upload.document.form') }}" class="mt-2 inline-block text-blue-600 text-sm hover:underline">Upload your first document</a>
            @endif
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Title</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Type</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Class</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Term / Session</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">File</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Uploaded</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @foreach($documents as $doc)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $doc->title }}</td>
                    <td class="px-4 py-3">
                        @php
                            $badges = [
                                'invoice'    => 'bg-green-100 text-green-700',
                                'assignment' => 'bg-blue-100 text-blue-700',
                                'newsletter' => 'bg-purple-100 text-purple-700',
                            ];
                            $labels = [
                                'invoice'    => 'Invoice',
                                'assignment' => 'Assignment',
                                'newsletter' => 'Newsletter',
                            ];
                            $parentLabels = [
                                'CIV' => 'Civilian',
                                'NO'  => 'Naval Officer',
                                'NR'  => 'NR / Other Rank',
                            ];
                        @endphp
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $badges[$doc->type] ?? '' }}">
                            {{ $labels[$doc->type] ?? ucfirst($doc->type) }}
                        </span>
                        @if($doc->type === 'invoice' && $doc->parent_status)
                        <span class="ml-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                            {{ $parentLabels[$doc->parent_status] ?? $doc->parent_status }}
                        </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-700">{{ $doc->class_name }}</td>
                    <td class="px-4 py-3 text-gray-700">{{ $doc->term }} TERM &mdash; {{ $doc->session }}</td>
                    <td class="px-4 py-3 text-gray-500 text-xs truncate max-w-[180px]" title="{{ $doc->original_name }}">
                        {{ $doc->original_name }}
                    </td>
                    <td class="px-4 py-3 text-gray-500 text-xs">{{ $doc->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('document.download', $doc->id) }}"
                               class="text-blue-600 hover:text-blue-800 text-xs font-medium">Download</a>
                            <form action="{{ route('delete.document', $doc->id) }}" method="POST"
                                  onsubmit="return confirm('Delete this document?')">
                                @csrf
                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-medium">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

</div>

@include('dashboard.footer')
