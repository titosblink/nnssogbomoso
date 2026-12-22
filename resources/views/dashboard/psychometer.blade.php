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
            </div>
            <a href="{{ route('viewstudent', $id) }}" class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-200 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Back
            </a>
        </div>
    </div>

    <!-- Psychomotor Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-900">Affective &amp; Psychomotor Domain</h3>
            <p class="text-xs text-gray-400 mt-0.5">Rate each trait from 1 (lowest) to 5 (highest)</p>
        </div>

        <form action="{{ route('storepsycho') }}" method="POST" class="p-6">
            @csrf
            <input type="hidden" name="idi" value="{{ $id }}">

            @php
            $fields = [
                ['name' => 'punctuality',  'label' => 'Punctuality'],
                ['name' => 'neatness',     'label' => 'Neatness'],
                ['name' => 'leadership',   'label' => 'Leadership'],
                ['name' => 'demeanor',     'label' => 'Demeanor'],
                ['name' => 'honesty',      'label' => 'Honesty'],
                ['name' => 'friendliness', 'label' => 'Friendliness'],
                ['name' => 'obedience',    'label' => 'Obedience'],
                ['name' => 'selfcontrol',  'label' => 'Self-Control'],
                ['name' => 'cooperation',  'label' => 'Co-operation'],
                ['name' => 'attentiveness','label' => 'Attentiveness'],
                ['name' => 'initiative',   'label' => 'Initiative'],
                ['name' => 'organisation', 'label' => 'Organisation'],
                ['name' => 'perseverance', 'label' => 'Perseverance'],
                ['name' => 'fluency',      'label' => 'Fluency'],
                ['name' => 'sports',       'label' => 'Sports'],
                ['name' => 'cultural',     'label' => 'Cultural'],
                ['name' => 'technical',    'label' => 'Technical'],
                ['name' => 'labour',       'label' => 'Labour'],
            ];
            @endphp

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 mb-6">
                @foreach($fields as $field)
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">{{ $field['label'] }}</label>
                    {{-- Item 13: Pre-fill existing values --}}
                    <select name="{{ $field['name'] }}" class="w-full px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                        <option value="">—</option>
                        @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ ($Psychomotor && $Psychomotor->{$field['name']} == $i) ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                @endforeach
            </div>

            {{-- Item 7 & 14: Attendance + Days Opened; Item 6: Class Teacher Comment; Item 13: Pre-fill --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-gray-100">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Days Present (Attendance)</label>
                    <input type="number" name="attendance" min="0" max="366" placeholder="e.g. 90"
                        value="{{ $Psychomotor->attendance ?? '' }}"
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400">
                </div>
                {{-- Item 7: Days Opened --}}
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Days Opened</label>
                    <input type="number" name="days_opened" min="0" max="366" placeholder="e.g. 100"
                        value="{{ $Psychomotor->days_opened ?? '' }}"
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Commandant's Comment</label>
                    <select name="prin_comm" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                        <option value="">-- Select Comment --</option>
                        @foreach($Principal as $comment)
                        <option value="{{ $comment->name }}" {{ ($Psychomotor && $Psychomotor->prin_comm === $comment->name) ? 'selected' : '' }}>{{ $comment->name }}</option>
                        @endforeach
                    </select>
                </div>
                {{-- Item 6: Class Teacher Comment --}}
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Class Teacher's Comment</label>
                    <textarea name="classteacher_comment" rows="3" placeholder="Enter class teacher's comment..."
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400 resize-none">{{ $Psychomotor->classteacher_comment ?? '' }}</textarea>
                </div>
            </div>

            <div class="mt-6">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition-colors">
                    Save Record
                </button>
            </div>
        </form>
    </div>

</div>

@include('dashboard.footer')
