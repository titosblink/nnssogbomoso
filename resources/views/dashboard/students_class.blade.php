@include('dashboard.header')
@include('dashboard.sidebar')
@include('dashboard.topbar')

<div class="space-y-4">

    @if (session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center gap-2 text-sm">
        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
        {{ session('success') }}
    </div>
    @endif

    @if (session('error'))
    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center gap-2 text-sm">
        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
        {{ session('error') }}
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-6 py-4 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <a href="{{ route('students') }}" class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors" title="Back to classes">
                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/></svg>
                </a>
                <div>
                    <h2 class="text-base font-semibold text-gray-900">{{ $class->name }}</h2>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $Students->count() }} {{ $Students->count() == 1 ? 'student' : 'students' }} enrolled</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button onclick="exportToExcel()" class="inline-flex items-center gap-1.5 px-3 py-2 bg-emerald-600 text-white rounded-lg text-xs font-semibold hover:bg-emerald-700 transition-colors">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                    Excel
                </button>
                <button onclick="exportToPDF()" class="inline-flex items-center gap-1.5 px-3 py-2 bg-red-600 text-white rounded-lg text-xs font-semibold hover:bg-red-700 transition-colors">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                    PDF
                </button>
                <a href="{{ route('bulkpsycho', $class->id) }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-violet-600 text-white rounded-lg text-xs font-semibold hover:bg-violet-700 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Bulk Psychomotor
                </a>
                <a href="{{ route('addstudent') }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-blue-600 text-white rounded-lg text-xs font-semibold hover:bg-blue-700 transition-colors">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/></svg>
                    Add Student
                </a>
            </div>
        </div>

        <div class="px-6 py-3 border-b border-gray-100">
            <div class="relative max-w-xs">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/></svg>
                <input type="text" id="searchInput"
                    class="w-full pl-9 pr-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400"
                    placeholder="Search by name or ID..." autocomplete="off">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm" id="studentsTable">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Student ID</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Full Name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Gender</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Parent Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Parent Phone</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody id="tableBody" class="divide-y divide-gray-50">
                    @forelse ($Students as $student)
                    <tr class="student-row hover:bg-gray-50/50 transition-colors">
                        <td class="px-4 py-3 text-gray-600 font-mono text-xs">{{ $student->studentid }}</td>
                        <td class="px-4 py-3"><span class="font-medium text-gray-900">{{ $student->surname }} {{ $student->othername }}</span></td>
                        <td class="px-4 py-3 text-gray-600">{{ $student->gender }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $student->parent }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $student->parent_phone }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('viewresult', $student->id) }}" target="_blank" class="p-1.5 text-amber-500 hover:text-amber-700 hover:bg-amber-50 rounded-lg transition-colors" title="View Result">
                                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/></svg>
                                </a>
                                <a href="{{ route('viewstudent', $student->id) }}" class="p-1.5 text-blue-500 hover:text-blue-700 hover:bg-blue-50 rounded-lg transition-colors" title="View Student">
                                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/></svg>
                                </a>
                                <a href="{{ route('studentdata', $student->id) }}" class="p-1.5 text-green-500 hover:text-green-700 hover:bg-green-50 rounded-lg transition-colors" title="Edit Record">
                                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('delstudent', $student->id) }}" class="inline"
                                    onsubmit="return confirm('Delete {{ $student->surname }} {{ $student->othername }} permanently?')">
                                    @csrf
                                    <button type="submit" class="p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Delete Student">
                                        <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyRow">
                        <td colspan="6" class="px-4 py-12 text-center text-gray-400 text-sm">No students enrolled in {{ $class->name }} yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <span id="pageInfo" class="text-xs text-gray-500"></span>
            <div id="pagination" class="flex items-center gap-1 flex-wrap"></div>
        </div>
    </div>

</div>

@push('scripts')
<script>
$(function () {
    const PER_PAGE = 20;
    let currentPage = 1;
    let filtered = [];

    const $rows  = $('#tableBody .student-row');
    const $noRes = $('<tr id="noResults"><td colspan="6" class="px-4 py-12 text-center text-gray-400 text-sm">No students match your search.</td></tr>');

    function applyFilter() {
        const q = $('#searchInput').val().toLowerCase().trim();
        filtered = $rows.filter(function () {
            return $(this).text().toLowerCase().includes(q);
        }).toArray();
        currentPage = 1;
        render();
    }

    function render() {
        const total      = filtered.length;
        const totalPages = Math.max(1, Math.ceil(total / PER_PAGE));
        if (currentPage > totalPages) currentPage = totalPages;

        const start = (currentPage - 1) * PER_PAGE;
        const end   = start + PER_PAGE;

        $rows.hide();
        $('#noResults').remove();

        if (total === 0) {
            $('#tableBody').append($noRes);
        } else {
            $(filtered).slice(start, end).show();
        }

        renderPagination(total, totalPages);
    }

    function renderPagination(total, totalPages) {
        const $pager = $('#pagination');
        const $info  = $('#pageInfo');
        $pager.empty();

        if (total === 0) { $info.text(''); return; }

        const start = (currentPage - 1) * PER_PAGE + 1;
        const end   = Math.min(currentPage * PER_PAGE, total);
        $info.text('Showing ' + start + '–' + end + ' of ' + total + ' student' + (total !== 1 ? 's' : ''));

        if (totalPages <= 1) return;

        $pager.append(pageBtn('&lsaquo;', currentPage - 1, currentPage === 1));

        getPageRange(currentPage, totalPages).forEach(function (p) {
            if (p === '…') {
                $pager.append('<span class="px-2 py-1.5 text-xs text-gray-400">…</span>');
            } else {
                $pager.append(pageBtn(p, p, false, p === currentPage));
            }
        });

        $pager.append(pageBtn('&rsaquo;', currentPage + 1, currentPage === totalPages));
    }

    function pageBtn(label, page, disabled, active) {
        const base = 'inline-flex items-center justify-center min-w-[30px] h-[30px] px-2 text-xs rounded-lg font-medium transition-colors';
        const cls  = disabled ? base + ' text-gray-300 cursor-not-allowed'
                   : active   ? base + ' bg-blue-600 text-white'
                              : base + ' text-gray-600 hover:bg-gray-100 border border-gray-200 cursor-pointer';
        if (disabled || active) return $('<span class="' + cls + '">' + label + '</span>');
        return $('<button type="button" class="' + cls + '" data-page="' + page + '">' + label + '</button>');
    }

    function getPageRange(cur, total) {
        if (total <= 7) {
            const r = [];
            for (let i = 1; i <= total; i++) r.push(i);
            return r;
        }
        if (cur <= 4)         return [1, 2, 3, 4, 5, '…', total];
        if (cur >= total - 3) return [1, '…', total-4, total-3, total-2, total-1, total];
        return [1, '…', cur - 1, cur, cur + 1, '…', total];
    }

    $('#searchInput').on('input', applyFilter);

    $(document).on('click', '#pagination button[data-page]', function () {
        currentPage = parseInt($(this).data('page'));
        render();
        $('html, body').animate({ scrollTop: $('#studentsTable').offset().top - 80 }, 150);
    });

    applyFilter();
});

function getVisibleRows() {
    return $('#tableBody .student-row:visible').map(function () {
        return [$(this).find('td').map(function () { return $(this).text().trim(); }).toArray().slice(0, 5)];
    }).toArray();
}

function exportToExcel() {
    const data = getVisibleRows();
    const ws = XLSX.utils.aoa_to_sheet([["Student ID", "Full Name", "Gender", "Parent Status", "Parent Phone"], ...data]);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "{{ $class->name }}");
    XLSX.writeFile(wb, "students-{{ Str::slug($class->name) }}.xlsx");
}

function exportToPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    const data = getVisibleRows();
    let y = 10;
    doc.setFontSize(14);
    doc.text("{{ $class->name }} — Student List", 10, y); y += 10;
    doc.setFontSize(9);
    data.forEach(function (row) {
        doc.text(row.join(" | "), 10, y);
        y += 8;
        if (y > 280) { doc.addPage(); y = 10; }
    });
    doc.save("students-{{ Str::slug($class->name) }}.pdf");
}
</script>
@endpush

@include('dashboard.footer')
