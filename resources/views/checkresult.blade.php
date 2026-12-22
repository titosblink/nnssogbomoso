@include('header')

<section class="min-h-screen bg-gradient-to-br from-[#001a4d] via-[#002266] to-[#003399] flex items-center justify-center py-16 px-4">
    <div class="w-full max-w-md">

        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <!-- Top accent stripe -->
            <div class="h-1.5 bg-gradient-to-r from-[#001a4d] via-blue-500 to-[#001a4d]"></div>

            <div class="p-8 sm:p-10">
                <!-- Logo & Title -->
                <div class="text-center mb-8">
                    <img src="{{ asset('assets/img/logo.png') }}" alt="NNSS Logo"
                        class="w-20 h-20 rounded-full mx-auto mb-4 object-cover border-4 border-blue-50 shadow-md">
                    <h1 class="text-2xl font-bold text-gray-900">Check Your Result</h1>
                    <p class="text-gray-500 text-sm mt-1.5">Enter your Registration Number to view your terminal report sheet</p>
                </div>

                @if(session('error'))
                <div class="mb-5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm flex items-start gap-2">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
                @endif

                <form method="POST" action="{{ route('myresult') }}">
                    @csrf

                    <div class="mb-5">
                        <label for="studentid" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Registration Number
                        </label>
                        <input
                            type="text"
                            id="studentid"
                            name="studentid"
                            required
                            autocomplete="off"
                            placeholder="e.g. NNS/2025/001"
                            value="{{ old('studentid') }}"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#001a4d] focus:border-transparent placeholder-gray-400 transition-all">
                        @error('studentid')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    @if(isset($availableSessions) && $availableSessions->count() > 1)
                    <div class="mb-5">
                        <label for="session" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Academic Session
                        </label>
                        <select id="session" name="session"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#001a4d] bg-white text-gray-700">
                            @foreach($availableSessions as $sess)
                            <option value="{{ $sess }}" {{ old('session', $availableSessions->first()) === $sess ? 'selected' : '' }}>
                                {{ $sess }} Session
                            </option>
                            @endforeach
                        </select>
                    </div>
                    @else
                    <input type="hidden" name="session" value="{{ $availableSessions->first() ?? '' }}">
                    @endif

                    <button type="submit"
                        class="w-full bg-[#001a4d] text-white py-3 rounded-xl font-semibold text-sm hover:bg-blue-900 active:bg-blue-950 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#001a4d]">
                        View My Result →
                    </button>
                </form>

                <div class="mt-6 pt-6 border-t border-gray-100 text-center">
                    <a href="/" class="text-sm text-[#001a4d] hover:text-blue-900 font-medium transition-colors">
                        ← Back to Home
                    </a>
                </div>
            </div>
        </div>

        <p class="text-center text-blue-200 text-xs mt-6 opacity-75">
            © {{ date('Y') }} Nigerian Navy Secondary School, Ogbomoso &mdash; All rights reserved.
        </p>
    </div>
</section>

@include('footer')
