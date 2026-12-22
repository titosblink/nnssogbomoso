@include('dashboard.header')
@include('dashboard.sidebar')
@include('dashboard.topbar')

<div class="space-y-4">

    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-6 py-4 border-b border-gray-100">
            <div>
                <h2 class="text-base font-semibold text-gray-900">Score Change Audit Log</h2>
                <p class="text-xs text-gray-400 mt-0.5">Last 500 assessment score changes across all teachers</p>
            </div>
            <div class="flex items-center gap-2 text-xs text-gray-500">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                Newest first
            </div>
        </div>

        <div class="px-6 py-3 border-b border-gray-100">
            <div class="relative max-w-xs">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/></svg>
                <input type="text" id="searchInput"
                    class="w-full pl-9 pr-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400"
                    placeholder="Search by student, subject, teacher..." autocomplete="off">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm" id="auditTable">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date / Time</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Teacher</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Student</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Class</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Subject</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Term</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Old Total</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">New Total</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Change</th>
                    </tr>
                </thead>
                <tbody id="tableBody" class="divide-y divide-gray-50">
                    @forelse($logs as $log)
                    <tr class="log-row hover:bg-gray-50/50 transition-colors">
                        <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($log->created_at)->format('d M Y, H:i') }}
                        </td>
                        <td class="px-4 py-3 text-xs font-medium text-gray-800">{{ $log->teacher_name ?? '—' }}</td>
                        <td class="px-4 py-3 text-xs text-gray-700">{{ $log->student_name ?? '—' }}</td>
                        <td class="px-4 py-3 text-xs">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">{{ $log->clas ?? '—' }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-700">{{ $log->subject }}</td>
                        <td class="px-4 py-3 text-center text-xs text-gray-500">{{ $log->term }}</td>
                        <td class="px-4 py-3 text-center text-xs font-mono text-gray-500">{{ $log->old_total ?? '—' }}</td>
                        <td class="px-4 py-3 text-center text-xs font-mono font-semibold text-gray-800">{{ $log->new_total }}</td>
                        <td class="px-4 py-3 text-center text-xs font-semibold">
                            @php
                                $diff = $log->old_total !== null ? round($log->new_total - $log->old_total, 2) : null;
                            @endphp
                            @if($diff === null)
                                <span class="text-blue-500">New</span>
                            @elseif($diff > 0)
                                <span class="text-emerald-600">+{{ $diff }}</span>
                            @elseif($diff < 0)
                                <span class="text-red-500">{{ $diff }}</span>
                            @else
                                <span class="text-gray-400">0</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyRow">
                        <td colspan="9" class="px-4 py-12 text-center text-gray-400 text-sm">No score changes recorded yet.</td>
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
    const PER_PAGE = 30;
    let currentPage = 1;
    let filtered = [];

    const $rows  = $('#tableBody .log-row');
    const $noRes = $('<tr id="noResults"><td colspan="9" class="px-4 py-12 text-center text-gray-400 text-sm">No entries match your search.</td></tr>');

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
        const s = (currentPage - 1) * PER_PAGE + 1;
        const e = Math.min(currentPage * PER_PAGE, total);
        $info.text('Showing ' + s + '–' + e + ' of ' + total + ' entr' + (total !== 1 ? 'ies' : 'y'));
        if (totalPages <= 1) return;
        $pager.append(pageBtn('&lsaquo;', currentPage - 1, currentPage === 1));
        getPageRange(currentPage, totalPages).forEach(function (p) {
            if (p === '…') { $pager.append('<span class="px-2 py-1.5 text-xs text-gray-400">…</span>'); }
            else { $pager.append(pageBtn(p, p, false, p === currentPage)); }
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
        if (total <= 7) { const r = []; for (let i = 1; i <= total; i++) r.push(i); return r; }
        if (cur <= 4)         return [1, 2, 3, 4, 5, '…', total];
        if (cur >= total - 3) return [1, '…', total-4, total-3, total-2, total-1, total];
        return [1, '…', cur - 1, cur, cur + 1, '…', total];
    }

    $('#searchInput').on('input', applyFilter);
    $(document).on('click', '#pagination button[data-page]', function () {
        currentPage = parseInt($(this).data('page'));
        render();
        $('html, body').animate({ scrollTop: $('#auditTable').offset().top - 80 }, 150);
    });

    applyFilter();
});
</script>
@endpush

@include('dashboard.footer')
