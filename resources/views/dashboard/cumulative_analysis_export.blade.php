<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($singleClass) && $singleClass ? $filterClass . ' — ' : '' }}Annual Analysis — {{ $session }} | NNSS Ogbomoso</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { font-family: Arial, sans-serif; font-size: 10pt; color: #111; background: #fff; padding: 20px; }

        .print-bar { display: flex; align-items: center; justify-content: space-between; background: #1e3a5f; color: #fff; padding: 10px 16px; border-radius: 8px; margin-bottom: 24px; }
        .print-bar p { font-size: 9pt; opacity: .8; }
        .print-btn { display: inline-flex; align-items: center; gap: 6px; background: #fff; color: #1e3a5f; border: none; padding: 8px 18px; font-size: 10pt; font-weight: 700; border-radius: 6px; cursor: pointer; }
        .print-btn:hover { background: #e8f0fe; }

        .school-header { display: flex; align-items: center; gap: 18px; border-bottom: 3px solid #1e3a5f; padding-bottom: 14px; margin-bottom: 20px; }
        .school-header img { width: 72px; height: 72px; border-radius: 50%; object-fit: cover; border: 3px solid #1e3a5f; flex-shrink: 0; }
        .school-header-text { flex: 1; }
        .school-header h1 { font-size: 15pt; font-weight: 800; color: #1e3a5f; text-transform: uppercase; letter-spacing: 1px; }
        .school-header h2 { font-size: 11pt; font-weight: 600; color: #333; margin-top: 4px; }
        .school-header p  { font-size: 9pt; color: #666; margin-top: 3px; }

        .terms-badge { display: inline-flex; gap: 8px; align-items: center; margin-bottom: 16px; }
        .term-pill { font-size: 8pt; padding: 3px 10px; border-radius: 20px; font-weight: 700; border: 1px solid; }
        .term-pill.active   { background: #dcfce7; color: #15803d; border-color: #86efac; }
        .term-pill.pending  { background: #fef9c3; color: #a16207; border-color: #fde047; }
        .report-type { font-size: 9pt; font-weight: 700; padding: 3px 12px; border-radius: 20px; background: #dbeafe; color: #1d4ed8; border: 1px solid #93c5fd; }

        .summary-cards { display: flex; gap: 10px; margin-bottom: 20px; }
        .card { flex: 1; border: 1px solid #ddd; border-radius: 6px; padding: 10px 14px; text-align: center; }
        .card .value { font-size: 20pt; font-weight: 800; }
        .card .label { font-size: 8pt; color: #555; margin-top: 2px; }
        .card.blue   { border-color: #3b82f6; background: #eff6ff; } .card.blue .value   { color: #2563eb; }
        .card.green  { border-color: #10b981; background: #ecfdf5; } .card.green .value  { color: #059669; }
        .card.violet { border-color: #7c3aed; background: #f5f3ff; } .card.violet .value { color: #7c3aed; }
        .card.amber  { border-color: #f59e0b; background: #fffbeb; } .card.amber .value  { color: #d97706; }

        .section-header { background: #1e3a5f; color: #fff; padding: 6px 10px; font-size: 11pt; font-weight: 700; margin-bottom: 8px; border-radius: 4px; }
        .sub-header { font-size: 9pt; font-weight: 700; color: #1e3a5f; border-bottom: 1px solid #1e3a5f; padding-bottom: 3px; margin: 12px 0 6px; text-transform: uppercase; letter-spacing: .5px; }

        table { border-collapse: collapse; width: 100%; margin-bottom: 10px; font-size: 8pt; }
        thead th { background: #1e3a5f; color: #fff; padding: 5px 6px; text-align: center; font-weight: 700; font-size: 7.5pt; white-space: nowrap; }
        thead th.left { text-align: left; }
        tbody td { border: 1px solid #d1d5db; padding: 3px 5px; vertical-align: middle; }
        tbody tr:nth-child(even) { background: #f9fafb; }
        td.center { text-align: center; }
        td.name   { font-weight: 600; white-space: nowrap; }
        td.cum    { font-weight: 800; text-align: center; }
        td.cum.good { color: #2563eb; } td.cum.ok { color: #d97706; } td.cum.poor { color: #dc2626; }
        td.pass   { color: #059669; font-weight: 700; text-align: center; }
        td.fail   { color: #dc2626; font-weight: 700; text-align: center; }
        td.change.up   { color: #059669; font-weight: 700; text-align: center; }
        td.change.down { color: #dc2626; font-weight: 700; text-align: center; }
        td.gray   { color: #6b7280; text-align: center; }

        .class-info { display: flex; border: 1px solid #d1d5db; border-radius: 6px; overflow: hidden; margin-bottom: 10px; }
        .class-info div { flex: 1; padding: 8px 10px; text-align: center; border-right: 1px solid #d1d5db; }
        .class-info div:last-child { border-right: none; }
        .ci-val { font-size: 14pt; font-weight: 800; }
        .ci-lbl { font-size: 7.5pt; color: #555; margin-top: 2px; }

        .top-students { display: flex; gap: 10px; margin-bottom: 10px; }
        .top-student  { flex: 1; border: 1px solid #d1d5db; border-radius: 6px; padding: 8px 10px; display: flex; align-items: center; gap: 8px; }
        .rank-badge   { width: 24px; height: 24px; border-radius: 50%; color: #fff; font-size: 10pt; font-weight: 800; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .rank-1 { background: #f59e0b; } .rank-2 { background: #9ca3af; } .rank-3 { background: #f97316; }

        .spread-row       { display: flex; align-items: center; gap: 10px; margin-bottom: 5px; }
        .spread-label     { width: 50px; text-align: right; font-size: 8.5pt; color: #555; flex-shrink: 0; }
        .spread-bar-wrap  { flex: 1; background: #f3f4f6; border-radius: 20px; height: 16px; overflow: hidden; }
        .spread-bar       { height: 100%; border-radius: 20px; display: flex; align-items: center; padding-left: 6px; }
        .spread-bar span  { font-size: 7.5pt; font-weight: 700; color: #fff; }

        .class-block { margin-bottom: 30px; }
        .page-break  { page-break-before: always; }
        .report-footer { text-align: center; font-size: 8pt; color: #999; border-top: 1px solid #e5e7eb; padding-top: 10px; margin-top: 20px; }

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

        @media print {
            body { padding: 10px; font-size: 9pt; }
            .print-bar { display: none !important; }
            .class-block { page-break-inside: avoid; }
            .page-break  { page-break-before: always; }
            table { font-size: 7.5pt; }
            thead th { font-size: 7pt; padding: 3px 4px; }
            tbody td  { padding: 2px 4px; }
            .school-header h1 { font-size: 13pt; }
            .school-header h2 { font-size: 10pt; }
        }
    </style>
</head>
<body>

    <div class="print-bar">
        <div>
            <strong>Annual / Cumulative Analysis Report</strong>
            <p>{{ $hasT3 ? 'All 3 Terms' : '1st + 2nd Term' }} &nbsp;&middot;&nbsp; {{ $session }} Session &nbsp;&middot;&nbsp; Nigerian Navy Secondary School, Ogbomoso</p>
        </div>
        <button class="print-btn" onclick="window.print()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/>
                <rect x="6" y="14" width="12" height="8"/>
            </svg>
            Print / Save as PDF
        </button>
    </div>

    <div class="school-header">
        <img src="{{ asset('assets/img/logo.png') }}" alt="NNSS Logo">
        <div class="school-header-text">
            <h1>Nigerian Navy Secondary School, Ogbomoso</h1>
            <h2>
                @if(isset($singleClass) && $singleClass)
                    {{ $filterClass }} &mdash; Annual / Cumulative Analysis
                @else
                    Annual / Cumulative Analysis Report
                @endif
            </h2>
            <p>Academic Session: {{ $session }} &nbsp;&middot;&nbsp; Generated: {{ now()->format('d F Y, g:i A') }}</p>
        </div>
    </div>

    <div class="terms-badge">
        <span class="term-pill active">1st Term ✓</span>
        <span class="term-pill active">2nd Term ✓</span>
        <span class="term-pill {{ $hasT3 ? 'active' : 'pending' }}">{{ $hasT3 ? '3rd Term ✓' : '3rd Term (pending)' }}</span>
        <span class="report-type">{{ $hasT3 ? 'Full Annual Report' : 'Mid-Year Report (2 Terms)' }}</span>
    </div>

    <div class="summary-cards">
        <div class="card blue">  <div class="value">{{ $totalClasses }}</div>  <div class="label">Classes Analysed</div></div>
        <div class="card green"> <div class="value">{{ $totalStudents }}</div> <div class="label">Students Analysed</div></div>
        <div class="card violet"><div class="value">{{ $overallAvg }}</div>    <div class="label">School Cum. Avg</div></div>
        <div class="card amber"> <div class="value">{{ $overallPassRate }}%</div><div class="label">Overall Pass Rate</div></div>
    </div>

    @if(empty($classData))
    <p style="text-align:center;color:#999;padding:40px;">No data available.</p>
    @else

    {{-- Overview table (skipped for single class) --}}
    @if(!isset($singleClass) || !$singleClass)
    <div class="section-header">All-Classes Cumulative Overview — {{ $session }}</div>
    <table>
        <thead>
            <tr>
                <th class="left">Class</th>
                <th>Students</th>
                <th>T1 Avg</th>
                <th>T2 Avg</th>
                @if($hasT3)<th>T3 Avg</th>@endif
                <th>Cum. Avg</th>
                <th>Pass Rate</th>
                <th>Passed All</th>
                <th class="left">Top Student</th>
            </tr>
        </thead>
        <tbody>
            @foreach($classData as $cd)
            <tr>
                <td class="name">{{ $cd['class'] }}</td>
                <td class="center">{{ $cd['studentCount'] }}</td>
                <td class="gray">{{ $cd['classAvgT1'] }}</td>
                <td class="gray">{{ $cd['classAvgT2'] }}</td>
                @if($hasT3)<td class="gray">{{ $cd['classAvgT3'] ?? '—' }}</td>@endif
                <td class="{{ $cd['classAvg'] >= 60 ? 'cum good' : ($cd['classAvg'] >= 40 ? 'cum ok' : 'cum poor') }}">{{ $cd['classAvg'] }}</td>
                <td class="{{ $cd['passRate'] >= 80 ? 'pass' : ($cd['passRate'] >= 60 ? 'center' : 'fail') }}" style="{{ $cd['passRate'] >= 60 && $cd['passRate'] < 80 ? 'color:#d97706;font-weight:700;text-align:center' : '' }}">{{ $cd['passRate'] }}%</td>
                <td class="center">{{ $cd['passedAll'] }} / {{ $cd['studentCount'] }}</td>
                <td>{{ !empty($cd['top3']) ? $cd['top3'][0]['name'] . ' (' . $cd['top3'][0]['cumAvg'] . ')' : '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    @foreach($classData as $idx => $cd)
    <div class="class-block {{ $idx === 0 && (!isset($singleClass) || !$singleClass) ? 'page-break' : ($idx > 0 ? 'page-break' : '') }}">

        <div class="section-header">
            {{ $cd['class'] }} &mdash; {{ $session }}
            &nbsp;|&nbsp; {{ $cd['hasT3'] ? 'Full Annual (3 Terms)' : 'Mid-Year (2 Terms)' }}
            &nbsp;|&nbsp; {{ $cd['isJSS'] ? 'Junior Secondary' : 'Senior Secondary' }}
        </div>

        <div class="class-info">
            <div><div class="ci-val" style="color:#2563eb">{{ $cd['studentCount'] }}</div><div class="ci-lbl">Students</div></div>
            <div><div class="ci-val" style="color:#7c3aed">{{ $cd['classAvg'] }}</div><div class="ci-lbl">Cum. Average</div></div>
            <div><div class="ci-val" style="color:#059669">{{ $cd['classAvgT1'] }}</div><div class="ci-lbl">T1 Avg</div></div>
            <div><div class="ci-val" style="color:#0284c7">{{ $cd['classAvgT2'] }}</div><div class="ci-lbl">T2 Avg</div></div>
            @if($cd['hasT3'])<div><div class="ci-val" style="color:#7c3aed">{{ $cd['classAvgT3'] }}</div><div class="ci-lbl">T3 Avg</div></div>@endif
            <div>
                <div class="ci-val" style="{{ $cd['passRate'] >= 80 ? 'color:#059669' : ($cd['passRate'] >= 60 ? 'color:#d97706' : 'color:#dc2626') }}">{{ $cd['passRate'] }}%</div>
                <div class="ci-lbl">Pass Rate</div>
            </div>
            <div><div class="ci-val" style="color:#0d9488">{{ $cd['passedAll'] }}</div><div class="ci-lbl">Passed All</div></div>
            @if($cd['mostImproved'])
            <div>
                <div style="font-size:9pt;font-weight:700;color:#059669">▲ {{ $cd['mostImproved']['name'] }}</div>
                <div class="ci-lbl">Most Improved ({{ $cd['mostImproved']['change'] > 0 ? '+' : '' }}{{ $cd['mostImproved']['change'] }})</div>
            </div>
            @endif
        </div>

        @if(!empty($cd['top3']))
        <div class="sub-header">Top Students (Cumulative)</div>
        <div class="top-students">
            @foreach($cd['top3'] as $i => $top)
            <div class="top-student">
                <div class="rank-badge rank-{{ $i + 1 }}">{{ $i + 1 }}</div>
                <div>
                    <div style="font-weight:700;font-size:9.5pt;">{{ $top['name'] }}</div>
                    <div style="font-size:8pt;color:#555;">
                        Cum. Avg: <strong>{{ $top['cumAvg'] }}</strong> &nbsp;&middot;&nbsp;
                        T1: {{ $top['t1'] }} &nbsp; T2: {{ $top['t2'] }}
                        @if($cd['hasT3'] && $top['t3'] !== null) &nbsp; T3: {{ $top['t3'] }} @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <div class="sub-header">Student Performance (Cumulative Averages)</div>
        <table>
            <thead>
                <tr>
                    <th style="width:20px">#</th>
                    <th class="left">Name</th>
                    <th>Subjs</th>
                    <th>T1 Avg</th>
                    <th>T2 Avg</th>
                    @if($cd['hasT3'])<th>T3 Avg</th>@endif
                    <th>Cum. Avg</th>
                    <th>Passed</th>
                    <th>Failed</th>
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
                    <td class="gray">{{ $stu['t1'] > 0 ? $stu['t1'] : '—' }}</td>
                    <td class="gray">{{ $stu['t2'] > 0 ? $stu['t2'] : '—' }}</td>
                    @if($cd['hasT3'])<td class="gray">{{ $stu['t3'] !== null && $stu['t3'] > 0 ? $stu['t3'] : '—' }}</td>@endif
                    <td class="{{ $stu['cumAvg'] >= 60 ? 'cum good' : ($stu['cumAvg'] >= 40 ? 'cum ok' : 'cum poor') }}">{{ $stu['cumAvg'] }}</td>
                    <td class="pass">{{ $stu['passed'] }}</td>
                    <td class="{{ $stu['failed'] > 0 ? 'fail' : 'center' }}">{{ $stu['failed'] > 0 ? $stu['failed'] : '—' }}</td>
                    <td class="{{ $stu['change'] !== null && $stu['change'] > 0 ? 'change up' : ($stu['change'] !== null && $stu['change'] < 0 ? 'change down' : 'center') }}">
                        @if($stu['change'] !== null)
                            {{ $stu['change'] > 0 ? '▲ ' : ($stu['change'] < 0 ? '▼ ' : '') }}{{ $stu['change'] != 0 ? abs($stu['change']) : '—' }}
                        @else —
                        @endif
                    </td>
                    <td style="color:#2563eb;font-size:7.5pt;">{{ $stu['best'] }}</td>
                    <td style="color:#dc2626;font-size:7.5pt;">{{ $stu['weakest'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="sub-header">
            Subject Performance (Cumulative)
            @if($cd['isJSS'])
                &nbsp;<span style="font-weight:400;font-size:7.5pt;">(A ≥70, B 60–69, C 50–59, P 40–49, F &lt;40)</span>
            @else
                &nbsp;<span style="font-weight:400;font-size:7.5pt;">(A ≥75, B 65–74, C 50–64, P 40–49, F &lt;40)</span>
            @endif
        </div>
        <table>
            <thead>
                <tr>
                    <th class="left">Subject</th>
                    <th>Students</th>
                    <th>Cum. Avg</th>
                    <th>T1 Avg</th>
                    <th>T2 Avg</th>
                    @if($cd['hasT3'])<th>T3 Avg</th>@endif
                    <th>Highest</th>
                    <th>Lowest</th>
                    <th>Pass Rate</th>
                    <th>A</th><th>B</th><th>C</th><th>P</th><th>F</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cd['subjects'] as $subj)
                <tr>
                    <td class="name">{{ $subj['subject'] }}</td>
                    <td class="center">{{ $subj['students'] }}</td>
                    <td class="{{ $subj['cumAvg'] >= 60 ? 'cum good' : ($subj['cumAvg'] >= 40 ? 'cum ok' : 'cum poor') }}">{{ $subj['cumAvg'] }}</td>
                    <td class="gray">{{ $subj['t1Avg'] > 0 ? $subj['t1Avg'] : '—' }}</td>
                    <td class="gray">{{ $subj['t2Avg'] > 0 ? $subj['t2Avg'] : '—' }}</td>
                    @if($cd['hasT3'])<td class="gray">{{ $subj['t3Avg'] !== null && $subj['t3Avg'] > 0 ? $subj['t3Avg'] : '—' }}</td>@endif
                    <td class="center" style="color:#059669;font-weight:600;">{{ $subj['highest'] }} <span style="color:#9ca3af;font-size:7pt;">({{ $subj['highName'] }})</span></td>
                    <td class="center" style="color:#dc2626;font-weight:600;">{{ $subj['lowest'] }} <span style="color:#9ca3af;font-size:7pt;">({{ $subj['lowName'] }})</span></td>
                    <td class="{{ $subj['passRate'] >= 80 ? 'pass' : ($subj['passRate'] >= 60 ? 'center' : 'fail') }}" style="{{ $subj['passRate'] >= 60 && $subj['passRate'] < 80 ? 'color:#d97706;font-weight:700;text-align:center' : '' }}">{{ $subj['passRate'] }}%</td>
                    <td class="center" style="color:#2563eb;font-weight:700;">{{ $subj['A'] }}</td>
                    <td class="center" style="color:#16a34a;font-weight:700;">{{ $subj['B'] }}</td>
                    <td class="center" style="color:#0d9488;font-weight:700;">{{ $subj['C'] }}</td>
                    <td class="center" style="color:#d97706;font-weight:700;">{{ $subj['P'] }}</td>
                    <td class="center" style="color:#dc2626;font-weight:700;">{{ $subj['F'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Subject Averages bar chart --}}
        <div class="sub-header">Subject Averages</div>
        <p style="font-size:7pt;color:#9ca3af;margin-bottom:6px;">Pass mark (40) | Credit (50)</p>
        @foreach($cd['subjects'] as $subj)
        @php $pct = min($subj['cumAvg'], 100); $bc = $subj['cumAvg'] >= 60 ? '#3b82f6' : ($subj['cumAvg'] >= 40 ? '#f59e0b' : '#ef4444'); @endphp
        <div class="chart-row">
            <div class="chart-label">{{ $subj['subject'] }}</div>
            <div class="chart-bar-wrap">
                <div class="chart-bar-inner">
                    <div class="chart-bar" style="width:{{ $pct }}%;background:{{ $bc }};"><span>{{ $subj['cumAvg'] }}</span></div>
                </div>
                <div class="marker-pass"></div>
                <div class="marker-credit"></div>
            </div>
            <div class="chart-val" style="color:{{ $bc }}">{{ $subj['cumAvg'] }}</div>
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

        {{-- Term-by-term subject average grouped chart --}}
        <div class="sub-header">Term-by-term Subject Average</div>
        <div class="chart-legend">
            <div class="legend-item"><div class="legend-dot" style="background:#3b82f6"></div> 1st Term</div>
            <div class="legend-item"><div class="legend-dot" style="background:#16a34a"></div> 2nd Term</div>
            @if($cd['hasT3'])<div class="legend-item"><div class="legend-dot" style="background:#7c3aed"></div> 3rd Term</div>@endif
        </div>
        @foreach($cd['subjects'] as $subj)
        <div class="chart-row" style="align-items:flex-start;margin-bottom:5px;">
            <div class="chart-label" style="padding-top:2px;">{{ $subj['subject'] }}</div>
            <div class="grouped-bars">
                <div class="grouped-bar" style="width:{{ min($subj['t1Avg'],100) }}%;background:#3b82f6;"><span>T1: {{ $subj['t1Avg'] }}</span></div>
                <div class="grouped-bar" style="width:{{ min($subj['t2Avg'],100) }}%;background:#16a34a;"><span>T2: {{ $subj['t2Avg'] }}</span></div>
                @if($cd['hasT3'] && $subj['t3Avg'] > 0)
                <div class="grouped-bar" style="width:{{ min($subj['t3Avg'],100) }}%;background:#7c3aed;"><span>T3: {{ $subj['t3Avg'] }}</span></div>
                @endif
            </div>
        </div>
        @endforeach

        <div class="sub-header">Spread of Student Averages</div>
        @php $maxSp = max(array_values($cd['spread'])); @endphp
        @foreach($cd['spread'] as $label => $count)
        @php $pct = $maxSp > 0 ? ($count / $maxSp) * 100 : 0;
             $color = $label === '<40' ? '#ef4444' : ($label === '80+' ? '#3b82f6' : '#6366f1'); @endphp
        <div class="spread-row">
            <div class="spread-label">{{ $label }}</div>
            <div class="spread-bar-wrap">
                @if($count > 0)
                <div class="spread-bar" style="width:{{ $pct }}%;background:{{ $color }};">
                    <span>{{ $count }} student{{ $count > 1 ? 's' : '' }}</span>
                </div>
                @endif
            </div>
        </div>
        @endforeach

    </div>
    @endforeach

    @endif

    <div class="report-footer">
        Nigerian Navy Secondary School, Ogbomoso &nbsp;&middot;&nbsp;
        Annual / Cumulative Analysis &mdash; {{ $session }} &nbsp;&middot;&nbsp;
        {{ $hasT3 ? 'All 3 Terms' : '1st + 2nd Term' }} &nbsp;&middot;&nbsp;
        Printed: {{ now()->format('d F Y') }}
    </div>

</body>
</html>
