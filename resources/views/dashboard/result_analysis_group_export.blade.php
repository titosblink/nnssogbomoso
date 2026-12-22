<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $filterGroup ? $filterGroup . ' — ' : '' }}Combined Analysis &mdash; {{ $currentTerm }} Term {{ $session }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { font-family: Arial, sans-serif; font-size: 10pt; color: #111; background: #fff; padding: 20px; }

        /* Print bar */
        .print-bar {
            display: flex; align-items: center; justify-content: space-between;
            background: #1e3a5f; color: #fff; padding: 10px 16px; border-radius: 8px; margin-bottom: 24px;
        }
        .print-bar p { font-size: 9pt; opacity: .8; }
        .print-btn {
            display: inline-flex; align-items: center; gap: 6px; background: #fff; color: #1e3a5f;
            border: none; padding: 8px 18px; font-size: 10pt; font-weight: 700; border-radius: 6px; cursor: pointer;
        }

        /* School header */
        .school-header { text-align: center; border-bottom: 2px solid #1e3a5f; padding-bottom: 12px; margin-bottom: 16px; }
        .school-header .restricted { font-size: 8pt; letter-spacing: 2px; color: #666; margin-bottom: 6px; }
        .school-header h1 { font-size: 14pt; font-weight: 800; color: #1e3a5f; text-transform: uppercase; }
        .school-header h2 { font-size: 11pt; font-weight: 700; color: #333; margin-top: 4px; }
        .school-header h3 { font-size: 13pt; font-weight: 800; color: #1e3a5f; text-transform: uppercase; margin-top: 6px; letter-spacing: .5px; }

        /* Section sub-header */
        .sub-header {
            font-size: 9pt; font-weight: 700; color: #1e3a5f; border-bottom: 1px solid #1e3a5f;
            padding-bottom: 2px; margin: 14px 0 6px; text-transform: uppercase; letter-spacing: .5px;
        }

        /* Summary cards */
        .summary-cards { display: flex; gap: 10px; margin-bottom: 14px; }
        .card { flex: 1; border-radius: 6px; padding: 8px 12px; text-align: center; border: 1px solid #ddd; }
        .card .val { font-size: 18pt; font-weight: 800; }
        .card .lbl { font-size: 7.5pt; color: #555; margin-top: 2px; }
        .card.violet { border-color: #7c3aed; background: #f5f3ff; } .card.violet .val { color: #7c3aed; }
        .card.green  { border-color: #10b981; background: #ecfdf5; } .card.green  .val { color: #059669; }
        .card.red    { border-color: #ef4444; background: #fef2f2; } .card.red    .val { color: #dc2626; }
        .card.blue   { border-color: #3b82f6; background: #eff6ff; } .card.blue   .val { color: #2563eb; }

        /* Comprehensive table */
        table { border-collapse: collapse; width: 100%; margin-bottom: 10px; font-size: 7.5pt; }
        thead th {
            background: #1e3a5f; color: #fff; padding: 4px 5px; text-align: center;
            font-weight: 700; font-size: 7pt; border: 1px solid #374151;
        }
        thead th.left { text-align: left; }
        tbody td { border: 1px solid #d1d5db; padding: 3px 4px; vertical-align: middle; text-align: center; }
        tbody tr:nth-child(even) { background: #f9fafb; }
        td.subj { text-align: left; font-weight: 600; white-space: nowrap; }
        td.sn   { color: #9ca3af; }
        td.grA  { color: #2563eb; font-weight: 700; }
        td.grB  { color: #16a34a; font-weight: 700; }
        td.grC  { color: #0d9488; font-weight: 700; }
        td.grP  { color: #d97706; font-weight: 700; }
        td.grF  { color: #dc2626; font-weight: 700; }
        td.pass { color: #059669; font-weight: 700; }
        td.fail { color: #dc2626; font-weight: 700; }
        td.cred { color: #7c3aed; font-weight: 700; }
        td.pctG { color: #059669; font-weight: 700; }
        td.pctR { color: #dc2626; font-weight: 700; }
        tr.total-row td { background: #1e3a5f; color: #fff; font-weight: 700; padding: 4px 5px; border-color: #374151; }
        tr.total-row td.em  { color: #6ee7b7; }
        tr.total-row td.red { color: #fca5a5; }
        tr.total-row td.vio { color: #c4b5fd; }

        /* Summary footer */
        .summary-footer { display: flex; gap: 30px; margin: 12px 0; padding: 10px 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; }
        .sf-item .sf-val { font-size: 16pt; font-weight: 800; }
        .sf-item .sf-lbl { font-size: 7.5pt; color: #555; margin-bottom: 2px; text-transform: uppercase; letter-spacing: .5px; }
        .sf-item.violet .sf-val { color: #7c3aed; }
        .sf-item.green  .sf-val { color: #059669; }
        .sf-item.red    .sf-val { color: #dc2626; }

        /* Charts */
        .chart-row   { display: flex; align-items: center; gap: 8px; margin-bottom: 3px; }
        .chart-label { width: 140px; text-align: right; font-size: 7.5pt; color: #374151; flex-shrink: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .chart-bar-wrap { flex: 1; height: 16px; background: #f3f4f6; border-radius: 3px; overflow: hidden; }
        .chart-bar { height: 100%; border-radius: 3px; display: flex; align-items: center; padding-left: 4px; min-width: 2px; }
        .chart-bar span { font-size: 6.5pt; font-weight: 700; color: #fff; white-space: nowrap; }
        .chart-val { width: 36px; text-align: right; font-size: 7.5pt; font-weight: 700; flex-shrink: 0; }

        /* Pie chart */
        .pie-section { display: flex; align-items: center; gap: 30px; margin-top: 10px; }
        .pie-wrap { flex-shrink: 0; }
        .pie-circle {
            width: 130px; height: 130px; border-radius: 50%;
        }
        .pie-legend { }
        .legend-row { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; }
        .legend-box { width: 16px; height: 16px; border-radius: 3px; flex-shrink: 0; }
        .legend-text { font-size: 9pt; }
        .legend-text strong { font-size: 11pt; display: block; }

        /* Bar chart: overall pass/fail */
        .overall-bars { max-width: 400px; margin-top: 6px; }
        .ob-row { display: flex; align-items: center; gap: 8px; margin-bottom: 5px; }
        .ob-label { width: 70px; font-size: 8pt; font-weight: 700; flex-shrink: 0; }
        .ob-bar-wrap { flex: 1; height: 20px; background: #f3f4f6; border-radius: 3px; overflow: hidden; }
        .ob-bar { height: 100%; border-radius: 3px; display: flex; align-items: center; padding-left: 6px; }
        .ob-bar span { font-size: 8pt; font-weight: 700; color: #fff; }
        .ob-val { width: 40px; text-align: right; font-size: 8.5pt; font-weight: 700; flex-shrink: 0; }

        /* Page breaks */
        .group-block { margin-bottom: 30px; }
        .page-break  { page-break-before: always; }

        @media print {
            @page { margin: 8mm; }
            body { padding: 4px; font-size: 8pt; }
            .print-bar { display: none !important; }

            .group-block {
                page-break-before: always;
                break-before: always;
                page-break-inside: avoid;
                break-inside: avoid;
            }
            .page-break {
                page-break-before: always;
                break-before: always;
            }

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

            .summary-cards { margin-bottom: 8px; gap: 6px; }
            .card { padding: 5px 8px; }
            .card .val { font-size: 14pt; }
            .sub-header { margin: 6px 0 4px; font-size: 7.5pt; }
            .summary-footer { margin: 5px 0 8px; padding: 5px 8px; gap: 16px; }
            .sf-item .sf-val { font-size: 11pt; }
            .chart-row { margin-bottom: 2px; }
            .ob-row { margin-bottom: 3px; }
        }
    </style>
</head>
<body>

    {{-- Print bar --}}
    <div class="print-bar">
        <div>
            <strong>{{ $filterGroup ? $filterGroup . ' ' : 'All Groups — ' }}Combined Result Analysis</strong>
            <p>{{ $currentTerm }} Term &nbsp;&middot;&nbsp; {{ $session }} Session &nbsp;&middot;&nbsp; Nigerian Navy Secondary School, Ogbomoso</p>
        </div>
        <button class="print-btn" onclick="window.print()">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/>
                <rect x="6" y="14" width="12" height="8"/>
            </svg>
            Print / Save as PDF
        </button>
    </div>

    @if(empty($allGroupData))
    <p style="text-align:center;color:#999;padding:60px;">No data found for the selected session and term.</p>
    @else

    @foreach($allGroupData as $gi => $gd)
    <div class="group-block {{ $gi > 0 ? 'page-break' : '' }}">

        {{-- School header --}}
        <div class="school-header">
            <p class="restricted">RESTRICTED</p>
            <h1>Nigerian Navy Secondary School, Iresa-Apa, Ogbomoso</h1>
            <h2>{{ $currentTerm }} Term — {{ $session }} Academic Session Examination</h2>
            <h3>{{ $gd['group'] }} Result Analysis</h3>
            <p style="font-size:8pt;color:#555;margin-top:4px;">
                Arms: {{ implode(', ', $gd['classes']) }} &nbsp;&middot;&nbsp;
                {{ $gd['studentCount'] }} students combined &nbsp;&middot;&nbsp;
                Generated: {{ now()->format('d F Y') }}
            </p>
        </div>

        {{-- Summary cards --}}
        <div class="summary-cards">
            <div class="card blue">
                <div class="val">{{ $gd['studentCount'] }}</div>
                <div class="lbl">Students Combined</div>
            </div>
            <div class="card violet">
                <div class="val">{{ $gd['overallCreditPct'] }}%</div>
                <div class="lbl">Credit &amp; Above</div>
            </div>
            <div class="card green">
                <div class="val">{{ $gd['overallPassPct'] }}%</div>
                <div class="lbl">% Passed</div>
            </div>
            <div class="card red">
                <div class="val">{{ $gd['overallFailPct'] }}%</div>
                <div class="lbl">% Failed</div>
            </div>
        </div>

        {{-- Comprehensive Table --}}
        @if($gd['isJSS'])
        {{-- JSS Format --}}
        <div class="sub-header">
            {{ $gd['group'] }} Subject Analysis
            <span style="font-weight:400;font-size:7.5pt;">(A ≥70, B 60–69, C 50–59, P 40–49, F &lt;40)</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width:22px">S/N</th>
                    <th class="left" style="min-width:120px">SUBJECT</th>
                    <th>A<br>(≥70)</th>
                    <th>B<br>(60–69)</th>
                    <th>C<br>(50–59)</th>
                    <th>P<br>(40–49)</th>
                    <th>F<br>(&lt;40)</th>
                    <th>Total<br>Students</th>
                    <th>No of<br>Pass</th>
                    <th>No of<br>Fail</th>
                    <th>Credit<br>&amp; Above</th>
                    <th>% Credit<br>&amp; Above</th>
                    <th>%<br>Passed</th>
                    <th>%<br>Failed</th>
                </tr>
            </thead>
            <tbody>
                @foreach($gd['subjects'] as $si => $subj)
                <tr>
                    <td class="sn">{{ $si + 1 }}</td>
                    <td class="subj">{{ $subj['subject'] }}</td>
                    <td class="grA">{{ $subj['A'] }}</td>
                    <td class="grB">{{ $subj['B'] }}</td>
                    <td class="grC">{{ $subj['C'] }}</td>
                    <td class="grP">{{ $subj['P'] }}</td>
                    <td class="grF">{{ $subj['F'] }}</td>
                    <td>{{ $subj['students'] }}</td>
                    <td class="pass">{{ $subj['noPass'] }}</td>
                    <td class="fail">{{ $subj['noFail'] }}</td>
                    <td class="cred">{{ $subj['creditAbove'] }}</td>
                    <td class="{{ $subj['creditPct'] >= 50 ? 'pctG' : 'pctR' }}">{{ $subj['creditPct'] }}%</td>
                    <td class="{{ $subj['passPct'] >= 50 ? 'pctG' : 'pctR' }}">{{ $subj['passPct'] }}%</td>
                    <td class="pctR">{{ $subj['failPct'] }}%</td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="2">TOTAL</td>
                    <td>{{ collect($gd['subjects'])->sum('A') }}</td>
                    <td>{{ collect($gd['subjects'])->sum('B') }}</td>
                    <td>{{ collect($gd['subjects'])->sum('C') }}</td>
                    <td>{{ collect($gd['subjects'])->sum('P') }}</td>
                    <td class="red">{{ collect($gd['subjects'])->sum('F') }}</td>
                    <td>{{ $gd['totalSubjStudents'] }}</td>
                    <td class="em">{{ $gd['totalClassPass'] }}</td>
                    <td class="red">{{ $gd['totalClassFail'] }}</td>
                    <td class="vio">{{ $gd['totalCreditAbove'] }}</td>
                    <td>{{ $gd['overallCreditPct'] }}%</td>
                    <td>{{ $gd['overallPassPct'] }}%</td>
                    <td class="red">{{ $gd['overallFailPct'] }}%</td>
                </tr>
            </tbody>
        </table>

        @else
        {{-- SS WAEC Format --}}
        <div class="sub-header">
            {{ $gd['group'] }} Subject Analysis — WAEC Grade Format
            <span style="font-weight:400;font-size:7pt;">(A1≥75, B2 70–74, B3 65–69, C4 60–64, C5 55–59, C6 50–54, D7 45–49, E8 40–44, F9&lt;40)</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width:20px">S/N</th>
                    <th class="left" style="min-width:110px">SUBJECT</th>
                    <th>A1</th><th>B2</th><th>B3</th><th>C4</th><th>C5</th><th>C6</th>
                    <th>D7</th><th>E8</th><th>F9</th>
                    <th>No of<br>Pass</th>
                    <th>No of<br>Fail</th>
                    <th>Credit<br>&amp;Above</th>
                    <th>%Credit<br>&amp;Above</th>
                    <th>%<br>Pass</th>
                    <th>%<br>Fail</th>
                </tr>
            </thead>
            <tbody>
                @foreach($gd['subjects'] as $si => $subj)
                <tr>
                    <td class="sn">{{ $si + 1 }}</td>
                    <td class="subj">{{ $subj['subject'] }}</td>
                    <td class="grA">{{ $subj['w_A1'] }}</td>
                    <td class="grB">{{ $subj['w_B2'] }}</td>
                    <td class="grB">{{ $subj['w_B3'] }}</td>
                    <td class="grC">{{ $subj['w_C4'] }}</td>
                    <td class="grC">{{ $subj['w_C5'] }}</td>
                    <td class="grC">{{ $subj['w_C6'] }}</td>
                    <td class="grP">{{ $subj['w_D7'] }}</td>
                    <td class="grP">{{ $subj['w_E8'] }}</td>
                    <td class="grF">{{ $subj['w_F9'] }}</td>
                    <td class="pass">{{ $subj['noPass'] }}</td>
                    <td class="fail">{{ $subj['noFail'] }}</td>
                    <td class="cred">{{ $subj['creditAbove'] }}</td>
                    <td class="{{ $subj['creditPct'] >= 50 ? 'pctG' : 'pctR' }}">{{ $subj['creditPct'] }}%</td>
                    <td class="{{ $subj['passPct'] >= 50 ? 'pctG' : 'pctR' }}">{{ $subj['passPct'] }}%</td>
                    <td class="pctR">{{ $subj['failPct'] }}%</td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="2">TOTAL</td>
                    <td>{{ collect($gd['subjects'])->sum('w_A1') }}</td>
                    <td>{{ collect($gd['subjects'])->sum('w_B2') }}</td>
                    <td>{{ collect($gd['subjects'])->sum('w_B3') }}</td>
                    <td>{{ collect($gd['subjects'])->sum('w_C4') }}</td>
                    <td>{{ collect($gd['subjects'])->sum('w_C5') }}</td>
                    <td>{{ collect($gd['subjects'])->sum('w_C6') }}</td>
                    <td>{{ collect($gd['subjects'])->sum('w_D7') }}</td>
                    <td>{{ collect($gd['subjects'])->sum('w_E8') }}</td>
                    <td class="red">{{ collect($gd['subjects'])->sum('w_F9') }}</td>
                    <td class="em">{{ $gd['totalClassPass'] }}</td>
                    <td class="red">{{ $gd['totalClassFail'] }}</td>
                    <td class="vio">{{ $gd['totalCreditAbove'] }}</td>
                    <td>{{ $gd['overallCreditPct'] }}%</td>
                    <td>{{ $gd['overallPassPct'] }}%</td>
                    <td class="red">{{ $gd['overallFailPct'] }}%</td>
                </tr>
            </tbody>
        </table>
        @endif

        {{-- Summary footer --}}
        <div class="summary-footer">
            <div class="sf-item violet">
                <div class="sf-lbl">% Credit &amp; Above</div>
                <div class="sf-val">{{ $gd['overallCreditPct'] }}%</div>
            </div>
            <div class="sf-item green">
                <div class="sf-lbl">% Passed</div>
                <div class="sf-val">{{ $gd['overallPassPct'] }}%</div>
            </div>
            <div class="sf-item red">
                <div class="sf-lbl">% Failed</div>
                <div class="sf-val">{{ $gd['overallFailPct'] }}%</div>
            </div>
        </div>

        {{-- Chart: % passed per subject --}}
        <div class="sub-header">Charts Showing the Percentage Score of Each Subject</div>
        <p style="font-size:7.5pt;color:#9ca3af;margin-bottom:6px;">% of students who passed (≥40) per subject — {{ $gd['group'] }} all arms combined</p>
        @foreach($gd['subjects'] as $subj)
        @php
            $p  = $subj['passPct'];
            $bc = $p >= 80 ? '#10b981' : ($p >= 60 ? '#3b82f6' : ($p >= 40 ? '#f59e0b' : '#ef4444'));
        @endphp
        <div class="chart-row">
            <div class="chart-label">{{ $subj['subject'] }}</div>
            <div class="chart-bar-wrap">
                <div class="chart-bar" style="width:{{ max($p,0) }}%;background:{{ $bc }};">
                    @if($p >= 8)<span>{{ $p }}%</span>@endif
                </div>
            </div>
            <div class="chart-val" style="color:{{ $bc }}">{{ $p }}%</div>
        </div>
        @endforeach

        {{-- Overall Percentage Passed and Failed bars --}}
        <div class="sub-header" style="margin-top:16px;">Overall Percentage Passed and Failed</div>
        <div class="overall-bars">
            <div class="ob-row">
                <div class="ob-label" style="color:#059669">% PASSED</div>
                <div class="ob-bar-wrap">
                    <div class="ob-bar" style="width:{{ $gd['overallPassPct'] }}%;background:#10b981;">
                        <span>{{ $gd['overallPassPct'] }}%</span>
                    </div>
                </div>
                <div class="ob-val" style="color:#059669">{{ $gd['overallPassPct'] }}%</div>
            </div>
            <div class="ob-row">
                <div class="ob-label" style="color:#dc2626">% FAILED</div>
                <div class="ob-bar-wrap">
                    <div class="ob-bar" style="width:{{ max($gd['overallFailPct'],0) }}%;background:#ef4444;">
                        @if($gd['overallFailPct'] >= 5)<span>{{ $gd['overallFailPct'] }}%</span>@endif
                    </div>
                </div>
                <div class="ob-val" style="color:#dc2626">{{ $gd['overallFailPct'] }}%</div>
            </div>
        </div>

        {{-- Pie chart --}}
        <div class="sub-header" style="margin-top:16px;">Pie Chart Showing the Overall Percentage Passed and Failed</div>
        @php
            $piePct  = $gd['overallPassPct'];
            $pieRad  = deg2rad($piePct / 100 * 360);
            $pieEx   = round(60 + 55 * sin($pieRad), 3);
            $pieEy   = round(60 - 55 * cos($pieRad), 3);
            $pieLg   = $piePct > 50 ? 1 : 0;
        @endphp
        <div class="pie-section">
            <div class="pie-wrap">
                <svg width="220" height="220" viewBox="0 0 120 120">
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
                <p style="font-size:7pt;color:#666;text-align:center;margin-top:4px;">
                    &bull; % Passed &nbsp;&bull; % Failed
                </p>
            </div>
            <div class="pie-legend">
                <div style="font-size:9pt;font-weight:700;text-decoration:underline;margin-bottom:10px;">KEY</div>
                <div class="legend-row">
                    <div class="legend-box" style="background:#10b981;"></div>
                    <div class="legend-text">% Passed &mdash; <strong>{{ $gd['overallPassPct'] }}%</strong></div>
                </div>
                <div class="legend-row">
                    <div class="legend-box" style="background:#ef4444;"></div>
                    <div class="legend-text">% Failed &mdash; <strong>{{ $gd['overallFailPct'] }}%</strong></div>
                </div>
                <div class="legend-row" style="margin-top:4px;">
                    <div class="legend-box" style="background:#7c3aed;"></div>
                    <div class="legend-text">% Credit &amp; Above &mdash; <strong>{{ $gd['overallCreditPct'] }}%</strong></div>
                </div>
            </div>
        </div>

    </div>{{-- /group-block --}}
    @endforeach

    @endif

    <div style="text-align:center;font-size:7.5pt;color:#9ca3af;border-top:1px solid #e5e7eb;padding-top:10px;margin-top:20px;">
        Nigerian Navy Secondary School, Ogbomoso &nbsp;&middot;&nbsp;
        Combined Result Analysis &mdash; {{ $currentTerm }} Term, {{ $session }} &nbsp;&middot;&nbsp;
        Printed: {{ now()->format('d F Y') }}
        <br><span style="letter-spacing:2px;font-size:7pt;">RESTRICTED</span>
    </div>

</body>
</html>
