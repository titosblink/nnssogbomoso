<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($singleClass) && $singleClass ? $filterClass . ' — ' : '' }}Result Analysis — {{ $currentTerm }} Term {{ $session }} | NNSS Ogbomoso</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }

        body {
            font-family: Arial, sans-serif;
            font-size: 10pt;
            color: #111;
            background: #fff;
            padding: 20px;
        }

        /* ---- Print button bar ---- */
        .print-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #1e3a5f;
            color: #fff;
            padding: 10px 16px;
            border-radius: 8px;
            margin-bottom: 24px;
        }
        .print-bar p { font-size: 9pt; opacity: .8; }
        .print-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fff;
            color: #1e3a5f;
            border: none;
            padding: 8px 18px;
            font-size: 10pt;
            font-weight: 700;
            border-radius: 6px;
            cursor: pointer;
        }
        .print-btn:hover { background: #e8f0fe; }

        /* ---- School header ---- */
        .school-header {
            display: flex;
            align-items: center;
            gap: 18px;
            border-bottom: 3px solid #1e3a5f;
            padding-bottom: 14px;
            margin-bottom: 20px;
        }
        .school-header img {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #1e3a5f;
            flex-shrink: 0;
        }
        .school-header-text { flex: 1; }
        .school-header h1 {
            font-size: 15pt;
            font-weight: 800;
            color: #1e3a5f;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .school-header h2 {
            font-size: 12pt;
            font-weight: 600;
            color: #333;
            margin-top: 4px;
        }
        .school-header p {
            font-size: 9pt;
            color: #666;
            margin-top: 3px;
        }
        @media print {
            .school-header img { width: 60px; height: 60px; }
            .school-header h1  { font-size: 13pt; }
            .school-header h2  { font-size: 10pt; }
        }

        /* ---- Summary cards ---- */
        .summary-cards {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .card {
            flex: 1;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 10px 14px;
            text-align: center;
        }
        .card .value { font-size: 20pt; font-weight: 800; }
        .card .label { font-size: 8pt; color: #555; margin-top: 2px; }
        .card.blue   { border-color: #3b82f6; background: #eff6ff; }
        .card.green  { border-color: #10b981; background: #ecfdf5; }
        .card.violet { border-color: #7c3aed; background: #f5f3ff; }
        .card.amber  { border-color: #f59e0b; background: #fffbeb; }
        .card.blue   .value { color: #2563eb; }
        .card.green  .value { color: #059669; }
        .card.violet .value { color: #7c3aed; }
        .card.amber  .value { color: #d97706; }

        /* ---- Section headers ---- */
        .section-header {
            background: #1e3a5f;
            color: #fff;
            padding: 6px 10px;
            font-size: 11pt;
            font-weight: 700;
            margin-bottom: 8px;
            border-radius: 4px;
        }
        .sub-header {
            font-size: 9pt;
            font-weight: 700;
            color: #1e3a5f;
            border-bottom: 1px solid #1e3a5f;
            padding-bottom: 3px;
            margin: 12px 0 6px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        /* ---- Tables ---- */
        table { border-collapse: collapse; width: 100%; margin-bottom: 10px; font-size: 8pt; }
        thead th {
            background: #1e3a5f;
            color: #fff;
            padding: 5px 6px;
            text-align: center;
            font-weight: 700;
            font-size: 7.5pt;
            white-space: nowrap;
        }
        thead th.left { text-align: left; }
        tbody td { border: 1px solid #d1d5db; padding: 3px 5px; vertical-align: middle; }
        tbody tr:nth-child(even) { background: #f9fafb; }
        tbody tr:hover { background: #eff6ff; }
        td.center { text-align: center; }
        td.right  { text-align: right; }
        td.name   { font-weight: 600; white-space: nowrap; }
        td.pass   { color: #059669; font-weight: 700; text-align: center; }
        td.fail   { color: #dc2626; font-weight: 700; text-align: center; }
        td.avg    { font-weight: 800; text-align: center; }
        td.avg.good   { color: #2563eb; }
        td.avg.ok     { color: #d97706; }
        td.avg.poor   { color: #dc2626; }
        td.change.up   { color: #059669; font-weight: 700; text-align: center; }
        td.change.down { color: #dc2626; font-weight: 700; text-align: center; }

        /* ---- Class info strip ---- */
        .class-info {
            display: flex;
            gap: 0;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 10px;
        }
        .class-info div {
            flex: 1;
            padding: 8px 10px;
            text-align: center;
            border-right: 1px solid #d1d5db;
        }
        .class-info div:last-child { border-right: none; }
        .class-info .ci-val { font-size: 14pt; font-weight: 800; }
        .class-info .ci-lbl { font-size: 7.5pt; color: #555; margin-top: 2px; }

        /* ---- Top students ---- */
        .top-students {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }
        .top-student {
            flex: 1;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 8px 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .rank-badge {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            color: #fff;
            font-size: 10pt;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .rank-1 { background: #f59e0b; }
        .rank-2 { background: #9ca3af; }
        .rank-3 { background: #f97316; }

        /* ---- Score spread ---- */
        .spread-row { display: flex; align-items: center; gap: 10px; margin-bottom: 5px; }
        .spread-label { width: 50px; text-align: right; font-size: 8.5pt; color: #555; flex-shrink: 0; }
        .spread-bar-wrap { flex: 1; background: #f3f4f6; border-radius: 20px; height: 16px; overflow: hidden; }
        .spread-bar { height: 100%; border-radius: 20px; display: flex; align-items: center; padding-left: 6px; }
        .spread-bar span { font-size: 7.5pt; font-weight: 700; color: #fff; }
        .spread-count { width: 80px; font-size: 8pt; color: #555; }

        /* ---- Page breaks ---- */
        .class-block { margin-bottom: 30px; }
        .page-break  { page-break-before: always; }

        /* ---- Charts ---- */
        .chart-row   { display: flex; align-items: center; gap: 8px; margin-bottom: 3px; }
        .chart-label { width: 130px; text-align: right; font-size: 7.5pt; color: #374151; flex-shrink: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .chart-bar-wrap { flex: 1; position: relative; height: 16px; background: #f3f4f6; border-radius: 3px; overflow: visible; }
        .chart-bar-inner { height: 100%; border-radius: 3px; overflow: hidden; position: relative; }
        .chart-bar   { height: 100%; border-radius: 3px; display: flex; align-items: center; padding-left: 4px; min-width: 2px; }
        .chart-bar span { font-size: 7pt; font-weight: 700; color: #fff; white-space: nowrap; }
        .chart-val   { width: 30px; text-align: right; font-size: 7.5pt; font-weight: 700; flex-shrink: 0; }
        .marker-pass   { position: absolute; top: -3px; bottom: -3px; left: 40%; border-left: 1px dashed #6b7280; z-index: 2; }
        .marker-credit { position: absolute; top: -3px; bottom: -3px; left: 50%; border-left: 1px dashed #9ca3af; z-index: 2; }
        .stacked-wrap  { flex: 1; height: 16px; display: flex; border-radius: 3px; overflow: hidden; background:#f3f4f6; }
        .stacked-seg   { height: 100%; display: flex; align-items: center; justify-content: center; }
        .stacked-seg span { font-size: 6.5pt; font-weight: 700; color: #fff; }
        .grouped-bars  { display: flex; flex-direction: column; gap: 2px; flex: 1; }
        .grouped-bar   { height: 11px; border-radius: 2px; display: flex; align-items: center; padding-left: 4px; min-width: 2px; }
        .grouped-bar span { font-size: 6.5pt; font-weight: 700; color: #fff; white-space: nowrap; }
        .chart-legend  { display: flex; gap: 12px; margin-bottom: 6px; flex-wrap: wrap; }
        .legend-item   { display: flex; align-items: center; gap: 4px; font-size: 7.5pt; color: #555; }
        .legend-dot    { width: 10px; height: 10px; border-radius: 2px; flex-shrink: 0; }

        /* ---- Overview table ---- */
        .overview-table th { background: #374151; }

        /* ---- Comprehensive analysis tables ---- */
        td.grA  { color: #2563eb; font-weight: 700; }
        td.grB  { color: #16a34a; font-weight: 700; }
        td.grC  { color: #0d9488; font-weight: 700; }
        td.grP  { color: #d97706; font-weight: 700; }
        td.grF  { color: #dc2626; font-weight: 700; }
        td.cred { color: #7c3aed; font-weight: 700; }
        td.pctG { color: #059669; font-weight: 700; }
        td.pctR { color: #dc2626; font-weight: 700; }
        td.sn   { color: #9ca3af; }
        td.subj { text-align: left; font-weight: 600; white-space: nowrap; }
        tr.comp-total td { background: #1e3a5f !important; color: #fff; font-weight: 700; padding: 4px 5px; border-color: #374151; }
        tr.comp-total td.em  { color: #6ee7b7; }
        tr.comp-total td.red { color: #fca5a5; }
        tr.comp-total td.vio { color: #c4b5fd; }

        /* ---- Comprehensive summary footer ---- */
        .comp-summary { display: flex; gap: 24px; margin: 8px 0 12px; padding: 8px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; }
        .cs-item .cs-val { font-size: 13pt; font-weight: 800; }
        .cs-item .cs-lbl { font-size: 7pt; color: #555; margin-bottom: 2px; text-transform: uppercase; letter-spacing: .4px; }
        .cs-item.violet .cs-val { color: #7c3aed; }
        .cs-item.green  .cs-val { color: #059669; }
        .cs-item.red    .cs-val { color: #dc2626; }

        /* ---- Overall pass/fail bars ---- */
        .ob-row { display: flex; align-items: center; gap: 8px; margin-bottom: 4px; }
        .ob-label { width: 68px; font-size: 7.5pt; font-weight: 700; flex-shrink: 0; }
        .ob-bar-wrap { flex: 1; height: 17px; background: #f3f4f6; border-radius: 3px; overflow: hidden; }
        .ob-bar { height: 100%; border-radius: 3px; display: flex; align-items: center; padding-left: 5px; }
        .ob-bar span { font-size: 7pt; font-weight: 700; color: #fff; }
        .ob-val { width: 34px; text-align: right; font-size: 7.5pt; font-weight: 700; flex-shrink: 0; }

        /* ---- Pie chart ---- */
        .pie-section { display: flex; align-items: center; gap: 24px; margin-top: 8px; }
        .pie-circle  { width: 110px; height: 110px; border-radius: 50%; flex-shrink: 0; }
        .pie-legend .legend-row { display: flex; align-items: center; gap: 6px; margin-bottom: 8px; }
        .pie-legend .legend-box { width: 13px; height: 13px; border-radius: 2px; flex-shrink: 0; }
        .pie-legend .legend-text { font-size: 8.5pt; }
        .pie-legend .legend-text strong { font-size: 10pt; display: block; }

        /* ---- Year group section ---- */
        .group-section-header {
            background: #1e40af; color: #fff; padding: 6px 10px;
            font-size: 11pt; font-weight: 700; margin-bottom: 8px; border-radius: 4px;
        }
        .group-meta { font-size: 8pt; color: #555; margin-bottom: 10px; }

        /* ---- Footer ---- */
        .report-footer {
            text-align: center;
            font-size: 8pt;
            color: #999;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
            margin-top: 20px;
        }

        /* ---- PRINT OVERRIDES ---- */
        @media print {
            @page { margin: 8mm; }
            body { padding: 4px; font-size: 8pt; }
            .print-bar { display: none !important; }

            /* Each class / group block starts on its own page */
            .class-block {
                page-break-before: always;
                break-before: always;
                page-break-inside: avoid;
                break-inside: avoid;
            }
            .page-break {
                page-break-before: always;
                break-before: always;
            }

            /* Tables must not be split across pages */
            table {
                font-size: 6pt !important;
                width: 100% !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
            thead th {
                font-size: 5.5pt !important;
                padding: 2px 2px !important;
                white-space: nowrap;
            }
            tbody td {
                font-size: 6pt !important;
                padding: 1px 2px !important;
            }

            /* Tighten surrounding chrome so the table has max vertical room */
            .summary-cards { margin-bottom: 8px; gap: 6px; }
            .card { padding: 5px 8px; }
            .card .value { font-size: 14pt; }
            .sub-header { margin: 6px 0 4px; font-size: 7.5pt; }
            .comp-summary { margin: 5px 0 8px; padding: 5px 8px; gap: 16px; }
            .cs-item .cs-val { font-size: 11pt; }
            .class-info { margin-bottom: 6px; }
            .class-info .ci-val { font-size: 11pt; }
            .top-student { padding: 4px 6px; }
            .spread-row { margin-bottom: 3px; }
            .chart-row { margin-bottom: 2px; }
        }
    </style>
</head>
<body>

    {{-- Print bar --}}
    <div class="print-bar">
        <div>
            <strong>Result Analysis Report</strong>
            <p>{{ $currentTerm }} Term &nbsp;&middot;&nbsp; {{ $session }} Session &nbsp;&middot;&nbsp; Nigerian Navy Secondary School, Ogbomoso</p>
        </div>
        <button class="print-btn" onclick="window.print()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/>
                <rect x="6" y="14" width="12" height="8"/>
            </svg>
            Print / Save as PDF
        </button>
    </div>

    {{-- School header --}}
    <div class="school-header">
        <img src="{{ asset('assets/img/logo.png') }}" alt="NNSS Logo">
        <div class="school-header-text">
            <h1>Nigerian Navy Secondary School, Ogbomoso</h1>
            <h2>
                @if(isset($singleClass) && $singleClass)
                    {{ $filterClass }} &mdash; Result Analysis &mdash; {{ $currentTerm }} Term
                @else
                    Result Analysis Report &mdash; {{ $currentTerm }} Term
                @endif
            </h2>
            <p>Academic Session: {{ $session }} &nbsp;&middot;&nbsp; Generated: {{ now()->format('d F Y, g:i A') }}</p>
        </div>
    </div>

    {{-- School summary --}}
    <div class="summary-cards">
        <div class="card blue">
            <div class="value">{{ $totalClasses }}</div>
            <div class="label">Classes Analysed</div>
        </div>
        <div class="card green">
            <div class="value">{{ $totalStudents }}</div>
            <div class="label">Students Analysed</div>
        </div>
        <div class="card violet">
            <div class="value">{{ $overallAvg }}</div>
            <div class="label">School Average</div>
        </div>
        <div class="card amber">
            <div class="value">{{ $overallPassRate }}%</div>
            <div class="label">Subject Pass Rate</div>
        </div>
    </div>

    @if(empty($classData))
    <p style="text-align:center; color:#999; padding:40px;">No assessment data found for the {{ $session }} session.</p>
    @else

    {{-- ============================================================ --}}
    {{-- School-wide overview table (skipped for single-class export)  --}}
    {{-- ============================================================ --}}
    @if(!isset($singleClass) || !$singleClass)
    <div class="section-header">All-Classes Overview &mdash; {{ $session }}</div>
    <table class="overview-table">
        <thead>
            <tr>
                <th class="left">Class</th>
                <th>Students</th>
                <th>Class Average</th>
                <th>Subject Pass Rate</th>
                <th>Passed All Subjects</th>
                <th class="left">Top Student</th>
                <th class="left">Most Improved</th>
            </tr>
        </thead>
        <tbody>
            @foreach($classData as $cd)
            <tr>
                <td class="name">{{ $cd['class'] }}</td>
                <td class="center">{{ $cd['studentCount'] }}</td>
                <td class="{{ $cd['classAvg'] >= 60 ? 'avg good' : ($cd['classAvg'] >= 40 ? 'avg ok' : 'avg poor') }}">{{ $cd['classAvg'] }}</td>
                <td class="{{ $cd['passRate'] >= 80 ? 'pass' : ($cd['passRate'] >= 60 ? 'avg ok' : 'fail') }}">{{ $cd['passRate'] }}%</td>
                <td class="center">{{ $cd['passedAll'] }} / {{ $cd['studentCount'] }}</td>
                <td>{{ !empty($cd['top3']) ? $cd['top3'][0]['name'] . ' (' . $cd['top3'][0]['average'] . ')' : '—' }}</td>
                <td>
                    @if($cd['mostImproved'])
                        {{ $cd['mostImproved']['name'] }}
                        ({{ $cd['mostImproved']['change'] > 0 ? '+' : '' }}{{ $cd['mostImproved']['change'] }})
                    @else —
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @endif

    {{-- ============================================================ --}}
    {{-- Combined Year-Group Analysis                                   --}}
    {{-- ============================================================ --}}
    @if(!empty($groupData))
    <div class="page-break">
        <div class="section-header">Combined Analysis by Year Group &mdash; {{ $session }}</div>
    </div>

    @foreach($groupData as $gi => $gd)
    <div class="class-block {{ $gi > 0 ? 'page-break' : '' }}">

        <div class="group-section-header">
            {{ $gd['group'] }} &mdash; Combined ({{ implode(', ', $gd['classes']) }})
            &nbsp;|&nbsp; {{ $gd['studentCount'] }} Students
        </div>

        {{-- Comp summary cards --}}
        <div class="summary-cards">
            <div class="card blue"><div class="value">{{ $gd['studentCount'] }}</div><div class="label">Students Combined</div></div>
            <div class="card violet"><div class="value">{{ $gd['overallCreditPct'] }}%</div><div class="label">Credit &amp; Above</div></div>
            <div class="card green"><div class="value">{{ $gd['overallPassPct'] }}%</div><div class="label">% Passed</div></div>
            <div class="card amber"><div class="value">{{ $gd['overallFailPct'] }}%</div><div class="label">% Failed</div></div>
        </div>

        {{-- Comprehensive subject table --}}
        @if($gd['isJSS'])
        <div class="sub-header">Subject Analysis &mdash; {{ $gd['group'] }}
            <span style="font-weight:400;font-size:7.5pt;">(A ≥70, B 60–69, C 50–59, P 40–49, F &lt;40)</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width:22px">S/N</th><th class="left">SUBJECT</th>
                    <th>A<br>(≥70)</th><th>B<br>(60–69)</th><th>C<br>(50–59)</th><th>P<br>(40–49)</th><th>F<br>(&lt;40)</th>
                    <th>Total</th><th>No Pass</th><th>No Fail</th><th>Credit+</th><th>%Credit</th><th>%Pass</th><th>%Fail</th>
                </tr>
            </thead>
            <tbody>
                @foreach($gd['subjects'] as $si => $subj)
                <tr>
                    <td class="sn">{{ $si+1 }}</td><td class="subj">{{ $subj['subject'] }}</td>
                    <td class="grA">{{ $subj['A'] }}</td><td class="grB">{{ $subj['B'] }}</td>
                    <td class="grC">{{ $subj['C'] }}</td><td class="grP">{{ $subj['P'] }}</td>
                    <td class="grF">{{ $subj['F'] }}</td>
                    <td>{{ $subj['students'] }}</td>
                    <td class="pass">{{ $subj['noPass'] }}</td><td class="fail">{{ $subj['noFail'] }}</td>
                    <td class="cred">{{ $subj['creditAbove'] }}</td>
                    <td class="{{ $subj['creditPct'] >= 50 ? 'pctG' : 'pctR' }}">{{ $subj['creditPct'] }}%</td>
                    <td class="{{ $subj['passPct']   >= 50 ? 'pctG' : 'pctR' }}">{{ $subj['passPct'] }}%</td>
                    <td class="pctR">{{ $subj['failPct'] }}%</td>
                </tr>
                @endforeach
                <tr class="comp-total">
                    <td colspan="2">TOTAL</td>
                    <td>{{ collect($gd['subjects'])->sum('A') }}</td><td>{{ collect($gd['subjects'])->sum('B') }}</td>
                    <td>{{ collect($gd['subjects'])->sum('C') }}</td><td>{{ collect($gd['subjects'])->sum('P') }}</td>
                    <td class="red">{{ collect($gd['subjects'])->sum('F') }}</td>
                    <td>{{ $gd['totalSubjStudents'] }}</td>
                    <td class="em">{{ $gd['totalClassPass'] }}</td><td class="red">{{ $gd['totalClassFail'] }}</td>
                    <td class="vio">{{ $gd['totalCreditAbove'] }}</td>
                    <td>{{ $gd['overallCreditPct'] }}%</td><td>{{ $gd['overallPassPct'] }}%</td>
                    <td class="red">{{ $gd['overallFailPct'] }}%</td>
                </tr>
            </tbody>
        </table>
        @else
        <div class="sub-header">Subject Analysis &mdash; {{ $gd['group'] }} (WAEC Format)
            <span style="font-weight:400;font-size:7pt;">(A1≥75 B2 70–74 B3 65–69 C4 60–64 C5 55–59 C6 50–54 D7 45–49 E8 40–44 F9&lt;40)</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width:20px">S/N</th><th class="left">SUBJECT</th>
                    <th>A1</th><th>B2</th><th>B3</th><th>C4</th><th>C5</th><th>C6</th><th>D7</th><th>E8</th><th>F9</th>
                    <th>No Pass</th><th>No Fail</th><th>Credit+</th><th>%Credit</th><th>%Pass</th><th>%Fail</th>
                </tr>
            </thead>
            <tbody>
                @foreach($gd['subjects'] as $si => $subj)
                <tr>
                    <td class="sn">{{ $si+1 }}</td><td class="subj">{{ $subj['subject'] }}</td>
                    <td class="grA">{{ $subj['w_A1'] }}</td><td class="grB">{{ $subj['w_B2'] }}</td><td class="grB">{{ $subj['w_B3'] }}</td>
                    <td class="grC">{{ $subj['w_C4'] }}</td><td class="grC">{{ $subj['w_C5'] }}</td><td class="grC">{{ $subj['w_C6'] }}</td>
                    <td class="grP">{{ $subj['w_D7'] }}</td><td class="grP">{{ $subj['w_E8'] }}</td><td class="grF">{{ $subj['w_F9'] }}</td>
                    <td class="pass">{{ $subj['noPass'] }}</td><td class="fail">{{ $subj['noFail'] }}</td>
                    <td class="cred">{{ $subj['creditAbove'] }}</td>
                    <td class="{{ $subj['creditPct'] >= 50 ? 'pctG' : 'pctR' }}">{{ $subj['creditPct'] }}%</td>
                    <td class="{{ $subj['passPct']   >= 50 ? 'pctG' : 'pctR' }}">{{ $subj['passPct'] }}%</td>
                    <td class="pctR">{{ $subj['failPct'] }}%</td>
                </tr>
                @endforeach
                <tr class="comp-total">
                    <td colspan="2">TOTAL</td>
                    <td>{{ collect($gd['subjects'])->sum('w_A1') }}</td><td>{{ collect($gd['subjects'])->sum('w_B2') }}</td>
                    <td>{{ collect($gd['subjects'])->sum('w_B3') }}</td><td>{{ collect($gd['subjects'])->sum('w_C4') }}</td>
                    <td>{{ collect($gd['subjects'])->sum('w_C5') }}</td><td>{{ collect($gd['subjects'])->sum('w_C6') }}</td>
                    <td>{{ collect($gd['subjects'])->sum('w_D7') }}</td><td>{{ collect($gd['subjects'])->sum('w_E8') }}</td>
                    <td class="red">{{ collect($gd['subjects'])->sum('w_F9') }}</td>
                    <td class="em">{{ $gd['totalClassPass'] }}</td><td class="red">{{ $gd['totalClassFail'] }}</td>
                    <td class="vio">{{ $gd['totalCreditAbove'] }}</td>
                    <td>{{ $gd['overallCreditPct'] }}%</td><td>{{ $gd['overallPassPct'] }}%</td>
                    <td class="red">{{ $gd['overallFailPct'] }}%</td>
                </tr>
            </tbody>
        </table>
        @endif

        {{-- Summary footer --}}
        <div class="comp-summary">
            <div class="cs-item violet"><div class="cs-lbl">% Credit &amp; Above</div><div class="cs-val">{{ $gd['overallCreditPct'] }}%</div></div>
            <div class="cs-item green"> <div class="cs-lbl">% Passed</div>            <div class="cs-val">{{ $gd['overallPassPct'] }}%</div></div>
            <div class="cs-item red">   <div class="cs-lbl">% Failed</div>            <div class="cs-val">{{ $gd['overallFailPct'] }}%</div></div>
        </div>

        {{-- Bar chart: % passed per subject --}}
        <div class="sub-header">Charts Showing % Passed per Subject</div>
        @foreach($gd['subjects'] as $subj)
        @php $p=$subj['passPct']; $bc=$p>=80?'#10b981':($p>=60?'#3b82f6':($p>=40?'#f59e0b':'#ef4444')); @endphp
        <div class="chart-row">
            <div class="chart-label">{{ $subj['subject'] }}</div>
            <div class="chart-bar-wrap">
                <div class="chart-bar" style="width:{{ max($p,0) }}%;background:{{ $bc }};">
                    @if($p>=8)<span>{{ $p }}%</span>@endif
                </div>
            </div>
            <div class="chart-val" style="color:{{ $bc }}">{{ $p }}%</div>
        </div>
        @endforeach

        {{-- Overall pass/fail bars --}}
        <div class="sub-header" style="margin-top:14px;">Overall Percentage Passed and Failed</div>
        <div style="max-width:360px;margin-top:5px;">
            <div class="ob-row">
                <div class="ob-label" style="color:#059669">% PASSED</div>
                <div class="ob-bar-wrap"><div class="ob-bar" style="width:{{ $gd['overallPassPct'] }}%;background:#10b981;"><span>{{ $gd['overallPassPct'] }}%</span></div></div>
                <div class="ob-val" style="color:#059669">{{ $gd['overallPassPct'] }}%</div>
            </div>
            <div class="ob-row">
                <div class="ob-label" style="color:#dc2626">% FAILED</div>
                <div class="ob-bar-wrap"><div class="ob-bar" style="width:{{ max($gd['overallFailPct'],0) }}%;background:#ef4444;">@if($gd['overallFailPct']>=5)<span>{{ $gd['overallFailPct'] }}%</span>@endif</div></div>
                <div class="ob-val" style="color:#dc2626">{{ $gd['overallFailPct'] }}%</div>
            </div>
        </div>

        {{-- Pie chart --}}
        <div class="sub-header" style="margin-top:14px;">Pie Chart — Overall Percentage Passed and Failed</div>
        @php
            $piePct  = $gd['overallPassPct'];
            $pieRad  = deg2rad($piePct / 100 * 360);
            $pieEx   = round(60 + 55 * sin($pieRad), 3);
            $pieEy   = round(60 - 55 * cos($pieRad), 3);
            $pieLg   = $piePct > 50 ? 1 : 0;
        @endphp
        <div class="pie-section">
            <svg width="220" height="220" viewBox="0 0 120 120" style="flex-shrink:0;">
                <circle cx="60" cy="60" r="55" fill="#ef4444"/>
                @if($piePct >= 100)
                    <circle cx="60" cy="60" r="55" fill="#10b981"/>
                @elseif($piePct > 0)
                    <path d="M 60 60 L 60 5 A 55 55 0 {{ $pieLg }} 1 {{ $pieEx }} {{ $pieEy }} Z" fill="#10b981"/>
                @endif
                <circle cx="60" cy="60" r="22" fill="#fff"/>
                <text x="60" y="57" text-anchor="middle" font-size="9" font-weight="bold" fill="#111">{{ $piePct }}%</text>
                <text x="60" y="68" text-anchor="middle" font-size="7" fill="#555">passed</text>
            </svg>
            <div class="pie-legend">
                <div style="font-size:8.5pt;font-weight:700;text-decoration:underline;margin-bottom:8px;">KEY</div>
                <div class="legend-row"><div class="legend-box" style="background:#10b981;"></div><div class="legend-text">% Passed &mdash; <strong>{{ $gd['overallPassPct'] }}%</strong></div></div>
                <div class="legend-row"><div class="legend-box" style="background:#ef4444;"></div><div class="legend-text">% Failed &mdash; <strong>{{ $gd['overallFailPct'] }}%</strong></div></div>
                <div class="legend-row"><div class="legend-box" style="background:#7c3aed;"></div><div class="legend-text">% Credit &amp; Above &mdash; <strong>{{ $gd['overallCreditPct'] }}%</strong></div></div>
            </div>
        </div>

    </div>{{-- /group class-block --}}
    @endforeach
    @endif

    {{-- ============================================================ --}}
    {{-- Per-class sections                                             --}}
    {{-- ============================================================ --}}
    @foreach($classData as $idx => $cd)
    <div class="class-block {{ ($idx === 0 && (!isset($singleClass) || !$singleClass)) ? 'page-break' : ($idx > 0 ? 'page-break' : '') }}">

        <div class="section-header">
            {{ $cd['class'] }} &mdash; {{ $session }} &nbsp;|&nbsp;
            {{ $cd['isJSS'] ? 'Junior Secondary' : 'Senior Secondary' }}
        </div>

        {{-- Class info strip --}}
        <div class="class-info">
            <div>
                <div class="ci-val" style="color:#2563eb">{{ $cd['studentCount'] }}</div>
                <div class="ci-lbl">Students</div>
            </div>
            <div>
                <div class="ci-val" style="color:#7c3aed">{{ $cd['classAvg'] }}</div>
                <div class="ci-lbl">Class Average</div>
            </div>
            <div>
                <div class="ci-val" style="{{ $cd['passRate'] >= 80 ? 'color:#059669' : ($cd['passRate'] >= 60 ? 'color:#d97706' : 'color:#dc2626') }}">{{ $cd['passRate'] }}%</div>
                <div class="ci-lbl">Pass Rate</div>
            </div>
            <div>
                <div class="ci-val" style="color:#0d9488">{{ $cd['passedAll'] }}</div>
                <div class="ci-lbl">Passed All Subjects</div>
            </div>
            <div>
                <div style="font-size:9pt; font-weight:700; color:#059669">
                    @if($cd['mostImproved']) ▲ {{ $cd['mostImproved']['name'] }}
                    @else — @endif
                </div>
                <div class="ci-lbl">Most Improved
                    @if($cd['mostImproved'])({{ $cd['mostImproved']['change'] > 0 ? '+' : '' }}{{ $cd['mostImproved']['change'] }})@endif
                </div>
            </div>
        </div>

        {{-- Top students --}}
        @if(!empty($cd['top3']))
        <div class="sub-header">Top Students</div>
        <div class="top-students">
            @foreach($cd['top3'] as $i => $top)
            <div class="top-student">
                <div class="rank-badge rank-{{ $i + 1 }}">{{ $i + 1 }}</div>
                <div>
                    <div style="font-weight:700; font-size:9.5pt;">{{ $top['name'] }}</div>
                    <div style="font-size:8pt; color:#555;">Average: <strong>{{ $top['average'] }}</strong> &nbsp;&middot;&nbsp; Passed: {{ $top['passed'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Student performance table --}}
        <div class="sub-header">Student Performance</div>
        <table>
            <thead>
                <tr>
                    <th style="width:22px">#</th>
                    <th class="left">Name</th>
                    <th>Subjs</th>
                    <th>Average</th>
                    <th>Passed</th>
                    <th>Failed</th>
                    <th>1st Term</th>
                    <th>2nd Term</th>
                    <th>3rd Term</th>
                    <th>Change</th>
                    <th class="left">Best Subject</th>
                    <th class="left">Weakest Subject</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cd['students'] as $i => $stu)
                <tr>
                    <td class="center" style="color:#9ca3af">{{ $i + 1 }}</td>
                    <td class="name">{{ $stu['name'] }}</td>
                    <td class="center">{{ $stu['subjects'] }}</td>
                    <td class="{{ $stu['average'] >= 60 ? 'avg good' : ($stu['average'] >= 40 ? 'avg ok' : 'avg poor') }}">{{ $stu['average'] }}</td>
                    <td class="pass">{{ $stu['passed'] }}</td>
                    <td class="{{ $stu['failed'] > 0 ? 'fail' : 'center' }}">{{ $stu['failed'] > 0 ? $stu['failed'] : '—' }}</td>
                    <td class="center" style="color:#6b7280">{{ $stu['t1'] > 0 ? $stu['t1'] : '—' }}</td>
                    <td class="center" style="color:#6b7280">{{ $stu['t2'] > 0 ? $stu['t2'] : '—' }}</td>
                    <td class="center" style="font-weight:600">{{ $stu['t3'] > 0 ? $stu['t3'] : '—' }}</td>
                    <td class="{{ $stu['change'] !== null && $stu['change'] > 0 ? 'change up' : ($stu['change'] !== null && $stu['change'] < 0 ? 'change down' : 'center') }}">
                        @if($stu['change'] !== null)
                            {{ $stu['change'] > 0 ? '▲ ' : ($stu['change'] < 0 ? '▼ ' : '') }}{{ $stu['change'] != 0 ? abs($stu['change']) : '—' }}
                        @else —
                        @endif
                    </td>
                    <td style="color:#2563eb; font-size:7.5pt;">{{ $stu['best'] }}</td>
                    <td style="color:#dc2626; font-size:7.5pt;">{{ $stu['weakest'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Subject performance table --}}
        <div class="sub-header">
            Subject Performance
            @if($cd['isJSS'])
                &nbsp;<span style="font-weight:400; font-size:7.5pt;">(A ≥70, B 60–69, C 50–59, P 40–49, F &lt;40)</span>
            @else
                &nbsp;<span style="font-weight:400; font-size:7.5pt;">(A ≥75, B 65–74, C 50–64, P 40–49, F &lt;40)</span>
            @endif
        </div>
        <table>
            <thead>
                <tr>
                    <th class="left">Subject</th>
                    <th>Students</th>
                    <th>Average</th>
                    <th>Highest</th>
                    <th>Lowest</th>
                    <th>Pass Rate</th>
                    <th>A</th>
                    <th>B</th>
                    <th>C</th>
                    <th>P</th>
                    <th>F</th>
                    <th>1st Term</th>
                    <th>2nd Term</th>
                    <th>3rd Term</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cd['subjects'] as $subj)
                <tr>
                    <td class="name">{{ $subj['subject'] }}</td>
                    <td class="center">{{ $subj['students'] }}</td>
                    <td class="{{ $subj['average'] >= 60 ? 'avg good' : ($subj['average'] >= 40 ? 'avg ok' : 'avg poor') }}">{{ $subj['average'] }}</td>
                    <td class="center" style="color:#059669; font-weight:600;">{{ $subj['highest'] }} <span style="color:#9ca3af; font-size:7pt;">({{ $subj['highName'] }})</span></td>
                    <td class="center" style="color:#dc2626; font-weight:600;">{{ $subj['lowest'] }} <span style="color:#9ca3af; font-size:7pt;">({{ $subj['lowName'] }})</span></td>
                    <td class="{{ $subj['passRate'] >= 80 ? 'pass' : ($subj['passRate'] >= 60 ? 'avg ok' : 'fail') }}">{{ $subj['passRate'] }}%</td>
                    <td class="center" style="color:#2563eb; font-weight:700;">{{ $subj['A'] }}</td>
                    <td class="center" style="color:#16a34a; font-weight:700;">{{ $subj['B'] }}</td>
                    <td class="center" style="color:#0d9488; font-weight:700;">{{ $subj['C'] }}</td>
                    <td class="center" style="color:#d97706; font-weight:700;">{{ $subj['P'] }}</td>
                    <td class="center" style="color:#dc2626; font-weight:700;">{{ $subj['F'] }}</td>
                    <td class="center" style="color:#6b7280;">{{ $subj['t1'] > 0 ? $subj['t1'] : '—' }}</td>
                    <td class="center" style="color:#6b7280;">{{ $subj['t2'] > 0 ? $subj['t2'] : '—' }}</td>
                    <td class="center" style="font-weight:600;">{{ $subj['t3'] > 0 ? $subj['t3'] : '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Comprehensive Subject Analysis --}}
        @if($cd['isJSS'])
        <div class="sub-header">Comprehensive Subject Analysis &mdash; {{ $cd['class'] }}
            <span style="font-weight:400;font-size:7.5pt;">(A ≥70, B 60–69, C 50–59, P 40–49, F &lt;40)</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width:22px">S/N</th><th class="left">SUBJECT</th>
                    <th>A<br>(≥70)</th><th>B<br>(60–69)</th><th>C<br>(50–59)</th><th>P<br>(40–49)</th><th>F<br>(&lt;40)</th>
                    <th>Total</th><th>No Pass</th><th>No Fail</th><th>Credit+</th><th>%Credit</th><th>%Pass</th><th>%Fail</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cd['subjects'] as $si => $subj)
                <tr>
                    <td class="sn">{{ $si+1 }}</td><td class="subj">{{ $subj['subject'] }}</td>
                    <td class="grA">{{ $subj['A'] }}</td><td class="grB">{{ $subj['B'] }}</td>
                    <td class="grC">{{ $subj['C'] }}</td><td class="grP">{{ $subj['P'] }}</td>
                    <td class="grF">{{ $subj['F'] }}</td>
                    <td>{{ $subj['students'] }}</td>
                    <td class="pass">{{ $subj['noPass'] }}</td><td class="fail">{{ $subj['noFail'] }}</td>
                    <td class="cred">{{ $subj['creditAbove'] }}</td>
                    <td class="{{ $subj['creditPct'] >= 50 ? 'pctG' : 'pctR' }}">{{ $subj['creditPct'] }}%</td>
                    <td class="{{ $subj['passPct']   >= 50 ? 'pctG' : 'pctR' }}">{{ $subj['passPct'] }}%</td>
                    <td class="pctR">{{ $subj['failPct'] }}%</td>
                </tr>
                @endforeach
                <tr class="comp-total">
                    <td colspan="2">TOTAL</td>
                    <td>{{ collect($cd['subjects'])->sum('A') }}</td><td>{{ collect($cd['subjects'])->sum('B') }}</td>
                    <td>{{ collect($cd['subjects'])->sum('C') }}</td><td>{{ collect($cd['subjects'])->sum('P') }}</td>
                    <td class="red">{{ collect($cd['subjects'])->sum('F') }}</td>
                    <td>{{ $cd['totalSubjStudents'] }}</td>
                    <td class="em">{{ $cd['totalClassPass'] }}</td><td class="red">{{ $cd['totalClassFail'] }}</td>
                    <td class="vio">{{ $cd['totalCreditAbove'] }}</td>
                    <td>{{ $cd['overallCreditPct'] }}%</td><td>{{ $cd['overallPassPct'] }}%</td>
                    <td class="red">{{ $cd['overallFailPct'] }}%</td>
                </tr>
            </tbody>
        </table>
        @else
        <div class="sub-header">Comprehensive Subject Analysis &mdash; {{ $cd['class'] }} (WAEC Format)
            <span style="font-weight:400;font-size:7pt;">(A1≥75 B2 70–74 B3 65–69 C4 60–64 C5 55–59 C6 50–54 D7 45–49 E8 40–44 F9&lt;40)</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width:20px">S/N</th><th class="left">SUBJECT</th>
                    <th>A1</th><th>B2</th><th>B3</th><th>C4</th><th>C5</th><th>C6</th><th>D7</th><th>E8</th><th>F9</th>
                    <th>No Pass</th><th>No Fail</th><th>Credit+</th><th>%Credit</th><th>%Pass</th><th>%Fail</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cd['subjects'] as $si => $subj)
                <tr>
                    <td class="sn">{{ $si+1 }}</td><td class="subj">{{ $subj['subject'] }}</td>
                    <td class="grA">{{ $subj['w_A1'] }}</td><td class="grB">{{ $subj['w_B2'] }}</td><td class="grB">{{ $subj['w_B3'] }}</td>
                    <td class="grC">{{ $subj['w_C4'] }}</td><td class="grC">{{ $subj['w_C5'] }}</td><td class="grC">{{ $subj['w_C6'] }}</td>
                    <td class="grP">{{ $subj['w_D7'] }}</td><td class="grP">{{ $subj['w_E8'] }}</td><td class="grF">{{ $subj['w_F9'] }}</td>
                    <td class="pass">{{ $subj['noPass'] }}</td><td class="fail">{{ $subj['noFail'] }}</td>
                    <td class="cred">{{ $subj['creditAbove'] }}</td>
                    <td class="{{ $subj['creditPct'] >= 50 ? 'pctG' : 'pctR' }}">{{ $subj['creditPct'] }}%</td>
                    <td class="{{ $subj['passPct']   >= 50 ? 'pctG' : 'pctR' }}">{{ $subj['passPct'] }}%</td>
                    <td class="pctR">{{ $subj['failPct'] }}%</td>
                </tr>
                @endforeach
                <tr class="comp-total">
                    <td colspan="2">TOTAL</td>
                    <td>{{ collect($cd['subjects'])->sum('w_A1') }}</td><td>{{ collect($cd['subjects'])->sum('w_B2') }}</td>
                    <td>{{ collect($cd['subjects'])->sum('w_B3') }}</td><td>{{ collect($cd['subjects'])->sum('w_C4') }}</td>
                    <td>{{ collect($cd['subjects'])->sum('w_C5') }}</td><td>{{ collect($cd['subjects'])->sum('w_C6') }}</td>
                    <td>{{ collect($cd['subjects'])->sum('w_D7') }}</td><td>{{ collect($cd['subjects'])->sum('w_E8') }}</td>
                    <td class="red">{{ collect($cd['subjects'])->sum('w_F9') }}</td>
                    <td class="em">{{ $cd['totalClassPass'] }}</td><td class="red">{{ $cd['totalClassFail'] }}</td>
                    <td class="vio">{{ $cd['totalCreditAbove'] }}</td>
                    <td>{{ $cd['overallCreditPct'] }}%</td><td>{{ $cd['overallPassPct'] }}%</td>
                    <td class="red">{{ $cd['overallFailPct'] }}%</td>
                </tr>
            </tbody>
        </table>
        @endif

        {{-- Comprehensive summary + overall bars + pie --}}
        <div class="comp-summary">
            <div class="cs-item violet"><div class="cs-lbl">% Credit &amp; Above</div><div class="cs-val">{{ $cd['overallCreditPct'] }}%</div></div>
            <div class="cs-item green"> <div class="cs-lbl">% Passed</div>            <div class="cs-val">{{ $cd['overallPassPct'] }}%</div></div>
            <div class="cs-item red">   <div class="cs-lbl">% Failed</div>            <div class="cs-val">{{ $cd['overallFailPct'] }}%</div></div>
        </div>
        <div style="display:flex;gap:40px;flex-wrap:wrap;margin-bottom:10px;">
            {{-- Overall bars --}}
            <div>
                <p style="font-size:7.5pt;font-weight:700;color:#374151;margin-bottom:4px;">Overall Percentage Passed and Failed</p>
                <div style="max-width:300px;">
                    <div class="ob-row">
                        <div class="ob-label" style="color:#059669">% PASSED</div>
                        <div class="ob-bar-wrap"><div class="ob-bar" style="width:{{ $cd['overallPassPct'] }}%;background:#10b981;"><span>{{ $cd['overallPassPct'] }}%</span></div></div>
                        <div class="ob-val" style="color:#059669">{{ $cd['overallPassPct'] }}%</div>
                    </div>
                    <div class="ob-row">
                        <div class="ob-label" style="color:#dc2626">% FAILED</div>
                        <div class="ob-bar-wrap"><div class="ob-bar" style="width:{{ max($cd['overallFailPct'],0) }}%;background:#ef4444;">@if($cd['overallFailPct']>=5)<span>{{ $cd['overallFailPct'] }}%</span>@endif</div></div>
                        <div class="ob-val" style="color:#dc2626">{{ $cd['overallFailPct'] }}%</div>
                    </div>
                </div>
            </div>
            {{-- Pie chart --}}
            <div>
                <p style="font-size:7.5pt;font-weight:700;color:#374151;margin-bottom:4px;">Pie Chart — Passed vs Failed</p>
                @php
                    $piePct2 = $cd['overallPassPct'];
                    $pieRad2 = deg2rad($piePct2 / 100 * 360);
                    $pieEx2  = round(60 + 55 * sin($pieRad2), 3);
                    $pieEy2  = round(60 - 55 * cos($pieRad2), 3);
                    $pieLg2  = $piePct2 > 50 ? 1 : 0;
                @endphp
                <div class="pie-section">
                    <svg width="180" height="180" viewBox="0 0 120 120" style="flex-shrink:0;">
                        <circle cx="60" cy="60" r="55" fill="#ef4444"/>
                        @if($piePct2 >= 100)
                            <circle cx="60" cy="60" r="55" fill="#10b981"/>
                        @elseif($piePct2 > 0)
                            <path d="M 60 60 L 60 5 A 55 55 0 {{ $pieLg2 }} 1 {{ $pieEx2 }} {{ $pieEy2 }} Z" fill="#10b981"/>
                        @endif
                        <circle cx="60" cy="60" r="22" fill="#fff"/>
                        <text x="60" y="57" text-anchor="middle" font-size="9" font-weight="bold" fill="#111">{{ $piePct2 }}%</text>
                        <text x="60" y="68" text-anchor="middle" font-size="7" fill="#555">passed</text>
                    </svg>
                    <div class="pie-legend">
                        <div style="font-size:7.5pt;font-weight:700;text-decoration:underline;margin-bottom:5px;">KEY</div>
                        <div class="legend-row"><div class="legend-box" style="background:#10b981;"></div><div class="legend-text">% Passed &mdash; <strong>{{ $cd['overallPassPct'] }}%</strong></div></div>
                        <div class="legend-row"><div class="legend-box" style="background:#ef4444;"></div><div class="legend-text">% Failed &mdash; <strong>{{ $cd['overallFailPct'] }}%</strong></div></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Subject Averages bar chart --}}
        <div class="sub-header">Subject Averages</div>
        <p style="font-size:7pt;color:#9ca3af;margin-bottom:6px;">Pass mark (40) | Credit (50)</p>
        @foreach($cd['subjects'] as $subj)
        @php $pct = min($subj['average'], 100); $bc = $subj['average'] >= 60 ? '#3b82f6' : ($subj['average'] >= 40 ? '#f59e0b' : '#ef4444'); @endphp
        <div class="chart-row">
            <div class="chart-label">{{ $subj['subject'] }}</div>
            <div class="chart-bar-wrap">
                <div class="chart-bar-inner">
                    <div class="chart-bar" style="width:{{ $pct }}%;background:{{ $bc }};"><span>{{ $subj['average'] }}</span></div>
                </div>
                <div class="marker-pass"></div>
                <div class="marker-credit"></div>
            </div>
            <div class="chart-val" style="color:{{ $bc }}">{{ $subj['average'] }}</div>
        </div>
        @endforeach

        {{-- Grade Distribution stacked chart --}}
        <div class="sub-header">Grade Distribution</div>
        <div class="chart-legend">
            <div class="legend-item"><div class="legend-dot" style="background:#3b82f6"></div> A ({{ $cd['isJSS'] ? '≥70' : '≥75' }})</div>
            <div class="legend-item"><div class="legend-dot" style="background:#16a34a"></div> B ({{ $cd['isJSS'] ? '60–69' : '65–74' }})</div>
            <div class="legend-item"><div class="legend-dot" style="background:#0d9488"></div> C (50–{{ $cd['isJSS'] ? '59' : '64' }})</div>
            <div class="legend-item"><div class="legend-dot" style="background:#d97706"></div> P (40–49)</div>
            <div class="legend-item"><div class="legend-dot" style="background:#ef4444"></div> F (&lt;40)</div>
        </div>
        @foreach($cd['subjects'] as $subj)
        @php
            $tot = max($subj['students'], 1);
            $pA = $subj['A']/$tot*100; $pB = $subj['B']/$tot*100;
            $pC = $subj['C']/$tot*100; $pP = $subj['P']/$tot*100; $pF = $subj['F']/$tot*100;
        @endphp
        <div class="chart-row">
            <div class="chart-label">{{ $subj['subject'] }}</div>
            <div class="stacked-wrap">
                @if($pA>0)<div class="stacked-seg" style="width:{{ $pA }}%;background:#3b82f6;"><span>{{ $subj['A'] }}</span></div>@endif
                @if($pB>0)<div class="stacked-seg" style="width:{{ $pB }}%;background:#16a34a;"><span>{{ $subj['B'] }}</span></div>@endif
                @if($pC>0)<div class="stacked-seg" style="width:{{ $pC }}%;background:#0d9488;"><span>{{ $subj['C'] }}</span></div>@endif
                @if($pP>0)<div class="stacked-seg" style="width:{{ $pP }}%;background:#d97706;"><span>{{ $subj['P'] }}</span></div>@endif
                @if($pF>0)<div class="stacked-seg" style="width:{{ $pF }}%;background:#ef4444;"><span>{{ $subj['F'] }}</span></div>@endif
            </div>
        </div>
        @endforeach

        {{-- Term-by-term subject average --}}
        <div class="sub-header">Term-by-term Subject Average</div>
        <div class="chart-legend">
            <div class="legend-item"><div class="legend-dot" style="background:#3b82f6"></div> 1st Term</div>
            <div class="legend-item"><div class="legend-dot" style="background:#16a34a"></div> 2nd Term</div>
            <div class="legend-item"><div class="legend-dot" style="background:#7c3aed"></div> 3rd Term</div>
        </div>
        @foreach($cd['subjects'] as $subj)
        <div class="chart-row" style="align-items:flex-start;margin-bottom:5px;">
            <div class="chart-label" style="padding-top:2px;">{{ $subj['subject'] }}</div>
            <div class="grouped-bars">
                @if($subj['t1']>0)<div class="grouped-bar" style="width:{{ min($subj['t1'],100) }}%;background:#3b82f6;"><span>T1: {{ $subj['t1'] }}</span></div>@endif
                @if($subj['t2']>0)<div class="grouped-bar" style="width:{{ min($subj['t2'],100) }}%;background:#16a34a;"><span>T2: {{ $subj['t2'] }}</span></div>@endif
                @if($subj['t3']>0)<div class="grouped-bar" style="width:{{ min($subj['t3'],100) }}%;background:#7c3aed;"><span>T3: {{ $subj['t3'] }}</span></div>@endif
            </div>
        </div>
        @endforeach

        {{-- Score spread --}}
        <div class="sub-header">Spread of Student Averages</div>
        @php $maxSpread = max(array_values($cd['spread'])); @endphp
        @foreach($cd['spread'] as $label => $count)
        @php
            $pct   = $maxSpread > 0 ? ($count / $maxSpread) * 100 : 0;
            $color = $label === '<40' ? '#ef4444' : ($label === '80+' ? '#3b82f6' : '#6366f1');
        @endphp
        <div class="spread-row">
            <div class="spread-label">{{ $label }}</div>
            <div class="spread-bar-wrap">
                @if($count > 0)
                <div class="spread-bar" style="width:{{ $pct }}%; background:{{ $color }};">
                    <span>{{ $count }} student{{ $count > 1 ? 's' : '' }}</span>
                </div>
                @endif
            </div>
            <div class="spread-count" style="color:#9ca3af;">{{ $count === 0 ? '—' : '' }}</div>
        </div>
        @endforeach

    </div>{{-- /class-block --}}
    @endforeach

    @endif

    <div class="report-footer">
        Nigerian Navy Secondary School, Ogbomoso &nbsp;&middot;&nbsp;
        Result Analysis &mdash; {{ $currentTerm }} Term, {{ $session }} &nbsp;&middot;&nbsp;
        Printed: {{ now()->format('d F Y') }}
    </div>

</body>
</html>
