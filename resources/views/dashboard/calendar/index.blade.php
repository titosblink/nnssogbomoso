@include('dashboard.header')
@include('dashboard.sidebar')
@include('dashboard.topbar')

<div>
    <div class="flex items-center justify-between mb-5">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Academic Calendar</h1>
            <p class="text-xs text-gray-500 mt-0.5">Term dates, exams, holidays and events</p>
        </div>
        @if(Auth::user()->status === 'Admin')
        <button onclick="document.getElementById('addEventModal').classList.remove('hidden')"
            class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
            + Add Event
        </button>
        @endif
    </div>

    @if(session('success'))
    <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg text-sm font-medium">{{ session('success') }}</div>
    @endif

    {{-- Session filter --}}
    <form method="GET" action="{{ route('calendar') }}" class="flex items-center gap-2 mb-5">
        <label class="text-sm font-medium text-gray-600">Session:</label>
        <select name="session" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
            @foreach($allSessions as $sess)
            <option value="{{ $sess }}" {{ $sess == $filterSession ? 'selected' : '' }}>{{ $sess }}</option>
            @endforeach
        </select>
    </form>

    @if($events->isEmpty())
    <div class="bg-white rounded-xl border border-gray-200 p-10 text-center text-gray-400">
        No events for {{ $filterSession }}. Add one using the button above.
    </div>
    @else
    @php
    $typeColors = [
        'holiday'    => 'bg-red-100 text-red-700 border-red-200',
        'exam'       => 'bg-purple-100 text-purple-700 border-purple-200',
        'event'      => 'bg-blue-100 text-blue-700 border-blue-200',
        'term_start' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
        'term_end'   => 'bg-amber-100 text-amber-700 border-amber-200',
    ];
    $typeIcons = [
        'holiday' => '🏖️', 'exam' => '📝', 'event' => '📅',
        'term_start' => '🏫', 'term_end' => '🎓',
    ];
    @endphp
    <div class="space-y-2">
        @foreach($events as $event)
        @php $colors = $typeColors[$event->type] ?? 'bg-gray-100 text-gray-700 border-gray-200'; @endphp
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm flex items-center gap-4 px-5 py-3.5 hover:shadow-md transition-shadow">
            <div class="text-center shrink-0 w-14">
                <div class="text-2xl font-bold text-gray-800">{{ \Carbon\Carbon::parse($event->start_date)->format('d') }}</div>
                <div class="text-xs text-gray-400 font-medium">{{ \Carbon\Carbon::parse($event->start_date)->format('M') }}</div>
            </div>
            <div class="w-px h-10 bg-gray-200 shrink-0"></div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-bold text-gray-800">{{ $event->title }}</span>
                    <span class="text-xs px-2 py-0.5 rounded-full border font-semibold {{ $colors }}">
                        {{ $typeIcons[$event->type] ?? '' }} {{ ucfirst(str_replace('_', ' ', $event->type)) }}
                    </span>
                    @if($event->term)
                    <span class="text-xs text-gray-400">({{ $event->term }} Term)</span>
                    @endif
                </div>
                @if($event->description)
                <p class="text-xs text-gray-500 mt-0.5 truncate">{{ $event->description }}</p>
                @endif
                <p class="text-xs text-gray-400 mt-0.5">
                    {{ \Carbon\Carbon::parse($event->start_date)->format('d M Y') }}
                    @if($event->end_date && $event->end_date !== $event->start_date)
                    — {{ \Carbon\Carbon::parse($event->end_date)->format('d M Y') }}
                    @endif
                </p>
            </div>
            @if(Auth::user()->status === 'Admin')
            <form action="{{ route('calendar.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Delete this event?')">
                @csrf
                <button class="text-xs text-red-500 hover:text-red-700 font-medium">Delete</button>
            </form>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    {{-- Add Event Modal --}}
    @if(Auth::user()->status === 'Admin')
    <div id="addEventModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6">
            <h3 class="text-base font-bold text-gray-800 mb-4">Add Calendar Event</h3>
            <form action="{{ route('calendar.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="text-xs font-semibold text-gray-600">Title *</label>
                    <input type="text" name="title" required placeholder="e.g. 1st Term Begins"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mt-1 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-semibold text-gray-600">Start Date *</label>
                        <input type="date" name="start_date" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mt-1">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-600">End Date</label>
                        <input type="date" name="end_date" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mt-1">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-semibold text-gray-600">Type *</label>
                        <select name="type" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mt-1">
                            <option value="term_start">Term Start</option>
                            <option value="term_end">Term End</option>
                            <option value="exam">Exam</option>
                            <option value="holiday">Holiday</option>
                            <option value="event">Event</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-600">Term</label>
                        <select name="term" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mt-1">
                            <option value="">All Terms</option>
                            <option value="1ST">1st Term</option>
                            <option value="2ND">2nd Term</option>
                            <option value="3RD">3rd Term</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-600">Session *</label>
                    <input type="text" name="session" value="{{ $session }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mt-1">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-600">Description</label>
                    <textarea name="description" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mt-1"></textarea>
                </div>
                <div class="flex gap-2 pt-1">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg text-sm">Add Event</button>
                    <button type="button" onclick="document.getElementById('addEventModal').classList.add('hidden')"
                        class="flex-1 border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold py-2 rounded-lg text-sm">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>

@include('dashboard.footer')
