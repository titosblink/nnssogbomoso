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

    <!-- Student Data Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-sm font-semibold text-gray-900 mb-5">Update Student Data</h3>

        <form action="{{ route('storestudent') }}" method="POST">
            @csrf
            <input type="hidden" name="idi" value="{{ $id }}">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Surname</label>
                    <input type="text" name="surname" value="{{ $Students->surname }}" placeholder="Surname"
                        class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400 transition-all">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Other Name</label>
                    <input type="text" name="othername" value="{{ $Students->othername }}" placeholder="Other name"
                        class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400 transition-all">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Student ID</label>
                    <input type="text" name="studentid" value="{{ $Students->studentid }}" placeholder="Student ID"
                        class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400 transition-all">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Class <small class="text-gray-400">(current: {{ $Students->clas }})</small></label>
                    <select name="clas" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white transition-all">
                        <option value="">-- Select Class --</option>
                        @foreach($Classes as $class)
                        <option value="{{ $class->name }}" {{ $Students->clas === $class->name ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Gender <small class="text-gray-400">(current: {{ $Students->gender }})</small></label>
                    <select name="gender" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white transition-all">
                        <option value="">-- Select Gender --</option>
                        <option value="Male" {{ $Students->gender === 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ $Students->gender === 'Female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Date of Birth</label>
                    <input type="date" name="dob" value="{{ $Students->dob }}"
                        class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">State of Origin <small class="text-gray-400">(current: {{ $Students->states }})</small></label>
                    <select name="states" id="state" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white transition-all">
                        <option value="">-- Select State --</option>
                        @foreach(['Abia','Adamawa','Akwa Ibom','Anambra','Bauchi','Bayelsa','Benue','Borno','Cross River','Delta','Ebonyi','Edo','Ekiti','Enugu','Gombe','Imo','Jigawa','Kaduna','Kano','Katsina','Kebbi','Kogi','Kwara','Lagos','Nasarawa','Niger','Ogun','Ondo','Osun','Oyo','Plateau','Rivers','Sokoto','Taraba','Yobe','Zamfara','FCT'] as $state)
                        <option value="{{ $state }}" {{ $Students->states === $state ? 'selected' : '' }}>{{ $state }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Local Government <small class="text-gray-400">(current: {{ $Students->lga }})</small></label>
                    <select name="lga" id="lga" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white transition-all">
                        <option value="{{ $Students->lga }}">{{ $Students->lga ?: '-- Select LGA --' }}</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Place of Birth</label>
                    <input type="text" name="place_of_birth" value="{{ $Students->place_of_birth }}" placeholder="Place of birth"
                        class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400 transition-all">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Parent Phone</label>
                    <input type="tel" name="parent_phone" value="{{ $Students->parent_phone }}" placeholder="Parent phone number"
                        class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400 transition-all">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Parent Status <small class="text-gray-400">(current: {{ $Students->parent }})</small></label>
                    <select name="parent_status" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white transition-all">
                        <option value="">-- Select Status --</option>
                        <option value="Civilian" {{ $Students->parent === 'Civilian' ? 'selected' : '' }}>Civilian</option>
                        <option value="Officer" {{ $Students->parent === 'Officer' ? 'selected' : '' }}>Officer</option>
                        <option value="Other Rank" {{ $Students->parent === 'Other Rank' ? 'selected' : '' }}>Other Rank</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">House <small class="text-gray-400">(current: {{ $Students->house }})</small></label>
                    <select name="house" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white transition-all">
                        <option value="">-- Select House --</option>
                        @foreach($Houses as $house)
                        <option value="{{ $house->name }}" {{ $Students->house === $house->name ? 'selected' : '' }}>{{ $house->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Division <small class="text-gray-400">(current: {{ $Students->division }})</small></label>
                    <select name="division" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white transition-all">
                        <option value="">-- Select Division --</option>
                        @foreach($Divisions as $division)
                        <option value="{{ $division->name }}" {{ $Students->division === $division->name ? 'selected' : '' }}>{{ $division->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Parent Home Address</label>
                    <textarea name="parent_address" rows="2" placeholder="Parent / guardian address"
                        class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400 resize-none transition-all">{{ $Students->parent_address }}</textarea>
                </div>

            </div>

            <div class="mt-6 pt-4 border-t border-gray-100 flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition-colors">
                    Save Changes
                </button>
                <a href="{{ route('viewstudent', $id) }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-lg text-sm font-semibold hover:bg-gray-200 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>

</div>

@include('dashboard.footer')
