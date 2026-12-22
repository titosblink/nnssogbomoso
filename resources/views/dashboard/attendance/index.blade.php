@include('dashboard.header')
@include('dashboard.sidebar')
@include('dashboard.topbar')

<div>
    <div class="flex items-center justify-between mb-5">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Attendance</h1>
            <p class="text-xs text-gray-500 mt-0.5">{{ $term }} Term &middot; {{ $session }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('attendance.mark') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
                Mark Attendance
            </a>
            <a href="{{ route('attendance.report') }}" class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
                View Report
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <a href="{{ route('attendance.mark') }}" class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-md hover:border-blue-200 transition-all group">
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center mb-4 group-hover:bg-blue-100 transition-colors">
                <svg class="w-6 h-6 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>
            <h2 class="text-base font-bold text-gray-800">Mark Attendance</h2>
            <p class="text-sm text-gray-500 mt-1">Record daily attendance for a class. Mark students as present, absent, or late.</p>
        </a>
        <a href="{{ route('attendance.report') }}" class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-md hover:border-emerald-200 transition-all group">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center mb-4 group-hover:bg-emerald-100 transition-colors">
                <svg class="w-6 h-6 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <h2 class="text-base font-bold text-gray-800">Attendance Report</h2>
            <p class="text-sm text-gray-500 mt-1">View monthly attendance summary per class. See present, absent, and late counts per student.</p>
        </a>
    </div>
</div>

@include('dashboard.footer')
