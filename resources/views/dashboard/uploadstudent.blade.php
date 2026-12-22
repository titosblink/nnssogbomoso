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

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        {{-- Upload card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-violet-50 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-base font-semibold text-gray-900">Import Students via Excel</h2>
                    <p class="text-xs text-gray-400">Upload a filled Excel (.xlsx) or CSV file</p>
                </div>
            </div>

            <form action="{{ route('uploadstudent') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Excel / CSV File <span class="text-red-500">*</span>
                    </label>
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-8 text-center hover:border-violet-300 transition-colors cursor-pointer"
                         onclick="document.getElementById('excel_file').click()">
                        <svg class="w-10 h-10 text-gray-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-sm text-gray-500" id="excelFileLabel">Click to select Excel or CSV file</p>
                        <p class="text-xs text-gray-400 mt-1">.xlsx or .csv only</p>
                    </div>
                    <input type="file" id="excel_file" name="excel_file" accept=".xlsx,.csv" required class="hidden">
                </div>

                <button type="submit"
                    class="w-full px-5 py-2.5 bg-violet-600 text-white rounded-lg text-sm font-semibold hover:bg-violet-700 transition-colors">
                    Import Students
                </button>
            </form>
        </div>

        {{-- Template + instructions card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col gap-5">

            {{-- Download template button --}}
            <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 bg-emerald-100 rounded-lg flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-emerald-800">Download Excel Template</p>
                        <p class="text-xs text-emerald-600 mt-0.5">Get a pre-formatted template with all required columns and sample data already filled in.</p>
                        <button onclick="downloadTemplate()"
                            class="mt-3 inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 text-white rounded-lg text-xs font-semibold hover:bg-emerald-700 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            Download Template (.xlsx)
                        </button>
                    </div>
                </div>
            </div>

            {{-- Column guide --}}
            <div>
                <h3 class="text-sm font-semibold text-gray-800 mb-3">Column Reference Guide</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="px-3 py-2 text-left font-semibold text-gray-500 uppercase tracking-wider">Column</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-500 uppercase tracking-wider">Required</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-500 uppercase tracking-wider">Example / Notes</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <tr><td class="px-3 py-2 font-mono font-semibold text-blue-700">studentid</td><td class="px-3 py-2"><span class="text-red-500 font-semibold">Yes</span></td><td class="px-3 py-2 text-gray-500">NNS/2025/001</td></tr>
                            <tr class="bg-gray-50/50"><td class="px-3 py-2 font-mono font-semibold text-blue-700">studentname</td><td class="px-3 py-2"><span class="text-red-500 font-semibold">Yes</span></td><td class="px-3 py-2 text-gray-500">Surname only — e.g. ADEYEMI</td></tr>
                            <tr><td class="px-3 py-2 font-mono font-semibold text-blue-700">othername</td><td class="px-3 py-2 text-gray-400">No</td><td class="px-3 py-2 text-gray-500">First &amp; middle names — e.g. JOHN PAUL</td></tr>
                            <tr class="bg-gray-50/50"><td class="px-3 py-2 font-mono font-semibold text-blue-700">gender</td><td class="px-3 py-2"><span class="text-red-500 font-semibold">Yes</span></td><td class="px-3 py-2 text-gray-500">Male <em>or</em> Female</td></tr>
                            <tr><td class="px-3 py-2 font-mono font-semibold text-blue-700">class</td><td class="px-3 py-2"><span class="text-red-500 font-semibold">Yes</span></td><td class="px-3 py-2 text-gray-500">Must match a class name exactly — e.g. JSS1</td></tr>
                            <tr class="bg-gray-50/50"><td class="px-3 py-2 font-mono font-semibold text-blue-700">parentstat</td><td class="px-3 py-2 text-gray-400">No</td><td class="px-3 py-2 text-gray-500">Both Alive, Father Dead, etc.</td></tr>
                            <tr><td class="px-3 py-2 font-mono font-semibold text-blue-700">house</td><td class="px-3 py-2 text-gray-400">No</td><td class="px-3 py-2 text-gray-500">e.g. Alpha</td></tr>
                            <tr class="bg-gray-50/50"><td class="px-3 py-2 font-mono font-semibold text-blue-700">division</td><td class="px-3 py-2 text-gray-400">No</td><td class="px-3 py-2 text-gray-500">e.g. Navy</td></tr>
                            <tr><td class="px-3 py-2 font-mono font-semibold text-blue-700">dob</td><td class="px-3 py-2 text-gray-400">No</td><td class="px-3 py-2 text-gray-500">YYYY-MM-DD — e.g. 2010-05-15</td></tr>
                            <tr class="bg-gray-50/50"><td class="px-3 py-2 font-mono font-semibold text-blue-700">states</td><td class="px-3 py-2 text-gray-400">No</td><td class="px-3 py-2 text-gray-500">State of origin — e.g. Lagos</td></tr>
                            <tr><td class="px-3 py-2 font-mono font-semibold text-blue-700">lga</td><td class="px-3 py-2 text-gray-400">No</td><td class="px-3 py-2 text-gray-500">Local Government Area</td></tr>
                            <tr class="bg-gray-50/50"><td class="px-3 py-2 font-mono font-semibold text-blue-700">place_of_birth</td><td class="px-3 py-2 text-gray-400">No</td><td class="px-3 py-2 text-gray-500">City or town</td></tr>
                            <tr><td class="px-3 py-2 font-mono font-semibold text-blue-700">parent_address</td><td class="px-3 py-2 text-gray-400">No</td><td class="px-3 py-2 text-gray-500">Full address</td></tr>
                            <tr class="bg-gray-50/50"><td class="px-3 py-2 font-mono font-semibold text-blue-700">parent_phone</td><td class="px-3 py-2 text-gray-400">No</td><td class="px-3 py-2 text-gray-500">e.g. 08012345678</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Important notes --}}
            <div class="text-xs text-gray-500 space-y-1 border-t border-gray-100 pt-4">
                <p class="font-semibold text-gray-700">Important notes:</p>
                <p>• Row 1 must be the header row with exact column names as shown above.</p>
                <p>• Students with a duplicate <span class="font-mono font-semibold">studentid</span> will be skipped — no overwriting.</p>
                <p>• The <span class="font-mono font-semibold">class</span> value must exactly match a class already created in the system.</p>
                <p>• Leave optional columns blank — do not delete the column headers.</p>
            </div>
        </div>

    </div>

</div>

@push('scripts')
<script>
document.getElementById('excel_file').addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (file) document.getElementById('excelFileLabel').textContent = file.name;
});

function downloadTemplate() {
    const headers = [
        'studentid', 'studentname', 'othername', 'gender', 'class',
        'parentstat', 'house', 'division', 'dob', 'states',
        'lga', 'place_of_birth', 'parent_address', 'parent_phone'
    ];

    const sample1 = [
        'NNS/2025/001', 'ADEYEMI', 'JOHN PAUL', 'Male', 'JSS1',
        'Both Alive', 'Alpha', 'Navy', '2010-05-15', 'Oyo',
        'Ogbomoso', 'Ogbomoso', '12 Broad Street, Ogbomoso', '08012345678'
    ];

    const sample2 = [
        'NNS/2025/002', 'IBRAHIM', 'FATIMA', 'Female', 'JSS2',
        'Father Dead', 'Bravo', 'Army', '2009-11-20', 'Lagos',
        'Ikeja', 'Lagos', '5 Awolowo Road, Ikeja', '07087654321'
    ];

    const notes = [
        '← Required: unique ID', '← Required: surname only', '← Optional: first & middle names',
        '← Required: Male or Female', '← Required: must match existing class name',
        '← Optional', '← Optional: must match existing house', '← Optional: must match existing division',
        '← Optional: YYYY-MM-DD format', '← Optional: state of origin',
        '← Optional: local government area', '← Optional', '← Optional', '← Optional'
    ];

    const wb = XLSX.utils.book_new();
    const ws = XLSX.utils.aoa_to_sheet([headers, sample1, sample2, notes]);

    // Column widths
    ws['!cols'] = [
        {wch:18},{wch:18},{wch:20},{wch:10},{wch:10},
        {wch:15},{wch:10},{wch:10},{wch:14},{wch:12},
        {wch:15},{wch:18},{wch:28},{wch:16}
    ];

    // Bold the header row
    for (let c = 0; c < headers.length; c++) {
        const cellRef = XLSX.utils.encode_cell({r:0, c:c});
        if (!ws[cellRef]) ws[cellRef] = {};
        ws[cellRef].s = { font: { bold: true }, fill: { fgColor: { rgb: "1E3A5F" } } };
    }

    XLSX.utils.book_append_sheet(wb, ws, 'Students Template');
    XLSX.writeFile(wb, 'nnss_students_import_template.xlsx');
}
</script>
@endpush

@include('dashboard.footer')
