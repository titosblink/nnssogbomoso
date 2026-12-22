@include('dashboard.header')
@include('dashboard.sidebar')
@include('dashboard.topbar')

<div>
    <div class="flex items-center gap-3 mb-5">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Promotion History</h1>
            <p class="text-xs text-gray-500 mt-0.5">Log of all student promotions</p>
        </div>
        <a href="{{ route('promote') }}" class="ml-auto inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
            Promote Students
        </a>
    </div>

    @if($history->isEmpty())
    <div class="bg-white rounded-xl border border-gray-200 p-10 text-center">
        <p class="text-gray-400">No promotion records yet.</p>
    </div>
    @else
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase tracking-wide text-gray-500">
                    <th class="text-left px-5 py-3 font-semibold">Date</th>
                    <th class="text-left px-4 py-3 font-semibold">From Class</th>
                    <th class="text-left px-4 py-3 font-semibold">To Class</th>
                    <th class="text-center px-4 py-3 font-semibold">Students Promoted</th>
                    <th class="text-left px-4 py-3 font-semibold">Session</th>
                    <th class="text-left px-4 py-3 font-semibold">Promoted By</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($history as $h)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-5 py-3 text-gray-500 text-xs">{{ \Carbon\Carbon::parse($h->created_at)->format('d M Y, g:i A') }}</td>
                    <td class="px-4 py-3 font-semibold text-red-600">{{ $h->from_class }}</td>
                    <td class="px-4 py-3 font-semibold text-emerald-600">{{ $h->to_class }}</td>
                    <td class="text-center px-4 py-3 font-bold text-gray-700">{{ $h->student_count }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $h->session }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $h->promoter }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

@include('dashboard.footer')
