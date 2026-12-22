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

    @if($isAdmin)
    {{-- ── Admin: class selection grid ── --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-6 py-4 border-b border-gray-100">
            <div>
                <h2 class="text-base font-semibold text-gray-900">Students by Class</h2>
                <p class="text-xs text-gray-500 mt-0.5">Select a class to view and manage its students</p>
            </div>
            <a href="{{ route('addstudent') }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-blue-600 text-white rounded-lg text-xs font-semibold hover:bg-blue-700 transition-colors">
                <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/></svg>
                Add Student
            </a>
        </div>
        <div class="p-6">
            @if($Classes->isEmpty())
                <p class="text-sm text-gray-400 text-center py-8">No classes found. <a href="{{ route('addclass') }}" class="text-blue-500 hover:underline">Add a class</a> first.</p>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                    @foreach($Classes as $class)
                    <a href="{{ route('students.class', $class->id) }}"
                       class="group flex flex-col items-center justify-center gap-2 p-5 bg-gray-50 border border-gray-200 rounded-xl hover:bg-blue-50 hover:border-blue-300 transition-all text-center">
                        <div class="w-11 h-11 rounded-full bg-blue-100 flex items-center justify-center group-hover:bg-blue-200 transition-colors">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <span class="text-sm font-semibold text-gray-800 group-hover:text-blue-700 leading-tight">{{ $class->name }}</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-200 text-gray-600 group-hover:bg-blue-100 group-hover:text-blue-700 transition-colors">
                            {{ $class->student_count }} {{ $class->student_count == 1 ? 'student' : 'students' }}
                        </span>
                    </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    @else
    {{-- ── Teacher / class-teacher: jQuery search + pagination ── --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-6 py-4 border-b border-gray-100">
            <div>
                <h2 class="text-base font-semibold text-gray-900">My Class Students</h2>
                @isset($class_name)
                <p class="text-xs text-gray-500 mt-0.5">{{ $class_name }}</p>
                @endisset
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
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Class</th>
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
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">{{ $student->clas }}</span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $student->parent }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $student->parent_phone }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('viewresult', $student->id) }}" target="_blank" class="p-1.5 text-amber-500 hover:text-amber-700 hover:bg-amber-50 rounded-lg transition-colors" title="View Result">
                                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/></svg>
                                </a>
                                <a href="/viewstudent/{{ $student->id }}" class="p-1.5 text-blue-500 hover:text-blue-700 hover:bg-blue-50 rounded-lg transition-colors" title="View Student">
                                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/></svg>
                                </a>
                                @if($isClassTeacher)
                                <a href="{{ route('studentdata', $student->id) }}" class="p-1.5 text-green-500 hover:text-green-700 hover:bg-green-50 rounded-lg transition-colors" title="Edit Record">
                                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/></svg>
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyRow">
                        <td colspan="6" class="px-4 py-12 text-center text-gray-400 text-sm">No students found.</td>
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
    @endif

</div>

@push('scripts')
<script>
$(function () {
    const PER_PAGE = 20;
    let currentPage = 1;
    let filtered = [];

    const $rows   = $('#tableBody .student-row');
    const $noRes  = $('<tr id="noResults"><td colspan="6" class="px-4 py-12 text-center text-gray-400 text-sm">No students match your search.</td></tr>');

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
        const base    = 'inline-flex items-center justify-center min-w-[30px] h-[30px] px-2 text-xs rounded-lg font-medium transition-colors';
        const cls     = disabled ? base + ' text-gray-300 cursor-not-allowed'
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
        if (cur <= 4)          return [1, 2, 3, 4, 5, '…', total];
        if (cur >= total - 3)  return [1, '…', total-4, total-3, total-2, total-1, total];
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
</script>
@endpush

@include('dashboard.footer')
