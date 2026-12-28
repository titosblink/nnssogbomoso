@include('dashboard.header')
@include('dashboard.sidebar')
@include('dashboard.topbar')

<div>

    <!-- Page Header -->
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('class.documents') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Upload Document</h1>
            <p class="text-sm text-gray-500 mt-0.5">Upload an invoice, assignment or newsletter for a class</p>
        </div>
    </div>

    @if($errors->any())
    <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 w-full">
        <form action="{{ route('upload.document') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Class -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-sm font-semibold text-gray-700">Class <span class="text-red-500">*</span></label>
                    <label class="flex items-center gap-1.5 text-xs text-blue-600 cursor-pointer select-none">
                        <input type="checkbox" id="selectAllClasses" class="rounded">
                        <span>Select All</span>
                    </label>
                </div>
                <div class="border border-gray-300 rounded-lg p-3 max-h-56 overflow-y-auto bg-white">
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        @foreach($classes as $cls)
                        <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer hover:text-blue-700 bg-gray-50 hover:bg-blue-50 border border-gray-200 rounded-md px-2 py-1.5 transition-colors">
                            <input type="checkbox" name="class_names[]" value="{{ $cls->name }}"
                                class="class-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500 shrink-0"
                                {{ is_array(old('class_names')) && in_array($cls->name, old('class_names')) ? 'checked' : '' }}>
                            <span class="truncate">{{ $cls->name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-1">Select one or more classes to receive this document.</p>
            </div>

            <!-- Type -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Document Type <span class="text-red-500">*</span></label>
                <select name="type" id="docType" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Select Type --</option>
                    <option value="invoice"    {{ old('type') == 'invoice'    ? 'selected' : '' }}>School Fees Invoice (Next Term)</option>
                    <option value="assignment" {{ old('type') == 'assignment' ? 'selected' : '' }}>Assignment</option>
                    <option value="newsletter" {{ old('type') == 'newsletter' ? 'selected' : '' }}>Newsletter</option>
                </select>
            </div>

            <!-- Parent Status (only shown for invoice) -->
            <div id="parentStatusWrapper" style="display:none;">
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Parent Status <span class="text-red-500">*</span>
                    <span class="text-xs font-normal text-gray-400 ml-1">— who can download this invoice?</span>
                </label>
                <select name="parent_status" id="parentStatus"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Select Parent Category --</option>
                    <option value="CIV"  {{ old('parent_status') == 'CIV'  ? 'selected' : '' }}>Civilian (CIV)</option>
                    <option value="NO"   {{ old('parent_status') == 'NO'   ? 'selected' : '' }}>Naval Officer (NO)</option>
                    <option value="NR"   {{ old('parent_status') == 'NR'   ? 'selected' : '' }}>Naval Rating / Other Rank (NR)</option>
                </select>
                <p class="text-xs text-gray-400 mt-1">Only students whose parent matches this category will see this invoice.</p>
            </div>

            <!-- Title -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required
                    placeholder="e.g. 2nd Term School Fees Invoice 2025/2026"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Term -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Term <span class="text-red-500">*</span></label>
                <select name="term" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="1ST" {{ (old('term', $term) == '1ST') ? 'selected' : '' }}>1st Term</option>
                    <option value="2ND" {{ (old('term', $term) == '2ND') ? 'selected' : '' }}>2nd Term</option>
                    <option value="3RD" {{ (old('term', $term) == '3RD') ? 'selected' : '' }}>3rd Term</option>
                </select>
            </div>

            <!-- Session -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Session <span class="text-red-500">*</span></label>
                <input type="text" name="session" value="{{ old('session', $session) }}" required
                    placeholder="e.g. 2025/2026"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- File -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">File <span class="text-red-500">*</span></label>
                <input type="file" name="document" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <p class="text-xs text-gray-400 mt-1">Accepted: PDF, Word (DOC/DOCX), JPG, PNG &mdash; Max 10MB</p>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm transition-colors">
                    Upload Document
                </button>
                <a href="{{ route('class.documents') }}"
                    class="flex-1 text-center border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold py-2.5 rounded-lg text-sm transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>

</div>

<script>
    const selectAll = document.getElementById('selectAllClasses');
    const checkboxes = document.querySelectorAll('.class-checkbox');

    selectAll.addEventListener('change', () => {
        checkboxes.forEach(cb => cb.checked = selectAll.checked);
    });

    checkboxes.forEach(cb => cb.addEventListener('change', () => {
        selectAll.checked = [...checkboxes].every(c => c.checked);
        selectAll.indeterminate = !selectAll.checked && [...checkboxes].some(c => c.checked);
    }));

    const docType         = document.getElementById('docType');
    const parentWrapper   = document.getElementById('parentStatusWrapper');
    const parentStatus    = document.getElementById('parentStatus');

    function toggleParentStatus() {
        const isInvoice = docType.value === 'invoice';
        parentWrapper.style.display = isInvoice ? '' : 'none';
        parentStatus.required = isInvoice;
        if (!isInvoice) parentStatus.value = '';
    }

    docType.addEventListener('change', toggleParentStatus);
    toggleParentStatus(); // run on page load in case of old() value
</script>

@include('dashboard.footer')
