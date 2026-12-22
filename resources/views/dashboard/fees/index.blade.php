@include('dashboard.header')
@include('dashboard.sidebar')
@include('dashboard.topbar')

<div>
    <div class="mb-5">
        <h1 class="text-xl font-bold text-gray-800">Fee Payment Tracker</h1>
        <p class="text-xs text-gray-500 mt-0.5">Record and track school fee payments per class and term.</p>
    </div>

    @if(session('success'))
    <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg text-sm font-medium">{{ session('success') }}</div>
    @endif

    {{-- Filter bar --}}
    <form method="GET" action="{{ route('fees') }}" class="flex flex-wrap gap-3 mb-5 bg-white rounded-xl border border-gray-200 p-4">
        <div class="flex items-center gap-2">
            <label class="text-sm font-medium text-gray-600">Class:</label>
            <select name="class_name" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
                <option value="">-- All Classes --</option>
                @foreach($classes as $cls)
                <option value="{{ $cls->name }}" {{ $cls->name == $selectedClass ? 'selected' : '' }}>{{ $cls->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-2">
            <label class="text-sm font-medium text-gray-600">Session:</label>
            <select name="session" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
                @foreach($allSessions->merge([$session])->unique() as $sess)
                <option value="{{ $sess }}" {{ $sess == $filterSession ? 'selected' : '' }}>{{ $sess }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-2">
            <label class="text-sm font-medium text-gray-600">Term:</label>
            <select name="term" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
                <option value="1ST" {{ $filterTerm == '1ST' ? 'selected' : '' }}>1st Term</option>
                <option value="2ND" {{ $filterTerm == '2ND' ? 'selected' : '' }}>2nd Term</option>
                <option value="3RD" {{ $filterTerm == '3RD' ? 'selected' : '' }}>3rd Term</option>
            </select>
        </div>
    </form>

    @if($selectedClass && !empty($summary))
    {{-- Summary cards --}}
    <div class="flex gap-3 mb-5">
        <div class="flex-1 bg-emerald-600 rounded-xl px-4 py-3 text-white flex items-center gap-3">
            <div class="text-2xl font-bold">{{ $summary['paidCount'] }}</div>
            <div class="text-xs text-emerald-100">Students<br>Paid</div>
        </div>
        <div class="flex-1 bg-red-500 rounded-xl px-4 py-3 text-white flex items-center gap-3">
            <div class="text-2xl font-bold">{{ $summary['unpaidCount'] }}</div>
            <div class="text-xs text-red-100">Students<br>Unpaid</div>
        </div>
        <div class="flex-1 bg-blue-600 rounded-xl px-4 py-3 text-white flex items-center gap-3">
            <div class="text-2xl font-bold">₦{{ number_format($summary['totalAmount']) }}</div>
            <div class="text-xs text-blue-100">Total<br>Collected</div>
        </div>
    </div>
    @endif

    @if($selectedClass && $students->isNotEmpty())
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-sm font-bold text-gray-800">{{ $selectedClass }} &mdash; {{ $filterTerm }} Term, {{ $filterSession }}</h2>
            <span class="text-xs text-gray-400">{{ $students->count() }} students</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase tracking-wide text-gray-500">
                        <th class="text-left px-5 py-3 font-semibold">#</th>
                        <th class="text-left px-4 py-3 font-semibold">Student Name</th>
                        <th class="text-left px-4 py-3 font-semibold">Student ID</th>
                        <th class="text-center px-4 py-3 font-semibold">Status</th>
                        <th class="text-center px-4 py-3 font-semibold">Amount Paid</th>
                        <th class="text-center px-4 py-3 font-semibold">Method</th>
                        <th class="text-center px-4 py-3 font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($students as $i => $stu)
                    @php $pmt = $payments->get($stu->id); @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-2.5 text-gray-400">{{ $i+1 }}</td>
                        <td class="px-4 py-2.5 font-medium text-gray-800">{{ $stu->surname }} {{ $stu->othername }}</td>
                        <td class="px-4 py-2.5 font-mono text-xs text-gray-500">{{ $stu->studentid }}</td>
                        <td class="text-center px-4 py-2.5">
                            @if($pmt)
                            <span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full font-semibold">Paid</span>
                            @else
                            <span class="text-xs bg-red-100 text-red-600 px-2 py-0.5 rounded-full font-semibold">Unpaid</span>
                            @endif
                        </td>
                        <td class="text-center px-4 py-2.5 font-semibold text-gray-700">
                            {{ $pmt ? '₦' . number_format($pmt->amount) : '—' }}
                        </td>
                        <td class="text-center px-4 py-2.5 text-gray-500 text-xs">{{ $pmt?->payment_method ?? '—' }}</td>
                        <td class="text-center px-4 py-2.5">
                            <button onclick="openPayModal({{ $stu->id }}, '{{ addslashes($stu->surname . ' ' . $stu->othername) }}', {{ $pmt ? $pmt->amount : 0 }}, '{{ $pmt?->payment_method ?? 'Cash' }}', '{{ $pmt?->reference ?? '' }}')"
                                class="text-xs {{ $pmt ? 'text-blue-600' : 'text-emerald-600' }} hover:underline font-medium">
                                {{ $pmt ? 'Update' : 'Record Payment' }}
                            </button>
                            @if($pmt)
                            <form action="{{ route('fees.destroy', $pmt->id) }}" method="POST" class="inline" onsubmit="return confirm('Remove this payment record?')">
                                @csrf
                                <button type="submit" class="text-xs text-red-500 hover:underline font-medium ml-2">Remove</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Payment modal --}}
    <div id="payModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-sm p-6">
            <h3 class="text-base font-bold text-gray-800 mb-1" id="modalTitle">Record Payment</h3>
            <p class="text-xs text-gray-500 mb-4" id="modalStudentName"></p>
            <form action="{{ route('fees.store') }}" method="POST" class="space-y-3">
                @csrf
                <input type="hidden" name="student_id" id="modal_student_id">
                <input type="hidden" name="class_name" value="{{ $selectedClass }}">
                <input type="hidden" name="session" value="{{ $filterSession }}">
                <input type="hidden" name="term" value="{{ $filterTerm }}">
                <div>
                    <label class="text-xs font-semibold text-gray-600">Amount Paid (₦)</label>
                    <input type="number" name="amount" id="modal_amount" required min="0" step="0.01"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mt-1 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-600">Payment Method</label>
                    <select name="payment_method" id="modal_method" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mt-1">
                        <option>Cash</option><option>Bank Transfer</option><option>Cheque</option><option>Online</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-600">Reference / Receipt No.</label>
                    <input type="text" name="reference" id="modal_ref" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mt-1">
                </div>
                <div class="flex gap-2 pt-1">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg text-sm">Save</button>
                    <button type="button" onclick="closePayModal()" class="flex-1 border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold py-2 rounded-lg text-sm">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    <script>
    function openPayModal(id, name, amount, method, ref) {
        document.getElementById('modal_student_id').value = id;
        document.getElementById('modalStudentName').textContent = name;
        document.getElementById('modal_amount').value = amount || '';
        document.getElementById('modal_method').value = method || 'Cash';
        document.getElementById('modal_ref').value = ref || '';
        document.getElementById('payModal').classList.remove('hidden');
    }
    function closePayModal() { document.getElementById('payModal').classList.add('hidden'); }
    </script>
    @elseif(!$selectedClass)
    <div class="bg-white rounded-xl border border-gray-200 p-10 text-center text-gray-400">
        <p>Select a class above to view and record fee payments.</p>
    </div>
    @endif
</div>

@include('dashboard.footer')
