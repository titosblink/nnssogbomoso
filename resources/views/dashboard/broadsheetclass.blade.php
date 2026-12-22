<!DOCTYPE html>
<html>

<head>
    <title>BroadSheet</title>
    <link rel="shortcut icon" href="{{ asset('assets/img/logo.png') }}" type="image/x-icon" />

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
        }

        .container {
            width: 1200px;
            margin: auto;
            border: 2px solid #000;
            padding: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td,
        th {
            border: 1px solid #000;
            padding: 3px;
            text-align: center;
        }

        .no-border td {
            border: none;
        }

        .header-table td {
            border: none;
        }

        .logo {
            width: 80px;
        }

        .title {
            font-weight: bold;
            font-size: 16px;
        }

        .subtitle {
            font-size: 11px;
        }

        .section {
            background: #ddd;
            font-weight: bold;
        }

        .left {
            text-align: left;
        }

        .rotate {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            font-size: 10px;
        }

        .small {
            font-size: 10px;
        }

        .remark-pass {
            color: blue;
        }

        .remark-excellent {
            color: green;
        }

        .remark-fail {
            color: red;
        }

        .footer-line {
            border-bottom: 1px solid #000;
            display: inline-block;
            width: 70%;
        }
        @media print { .no-print { display: none !important; } }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
</head>

<body>

<div class="no-print" style="background:#1e3a5f; color:#fff; padding:10px 20px; display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:12px; border-radius:6px;">
    <a href="/broadsheet" style="color:#93c5fd; font-size:13px; font-weight:600; text-decoration:none; display:flex; align-items:center; gap:6px;">
        &#8592; Back to Broadsheet List
    </a>
    <span style="font-size:13px; font-weight:700;">{{ $classnamely }} &mdash; {{ $term }} Term Broadsheet</span>
    <span style="font-size:11px; color:#93c5fd;">Use the Export / Print buttons below</span>
</div>

    <div class="container">

        <!-- HEADER -->
        <table class="header-table">
            <tr>
                <td style="width: 10%;">
                    <img src="{{ asset('assets/img/logo.png') }}" class="logo">
                </td>

                <td style="text-align: center;">
                    <div class="title">NIGERIAN NAVY SECONDARY SCHOOL OGBOMOSO</div>
                    <div class="subtitle">IRE-AAPA, PMB 4011 OGBOMOSO, OYO STATE</div>
                    <div class="subtitle"><b>{{ $isJSS ? 'JUNIOR' : 'SENIOR' }} SEC. SCH. {{ $term }} TERM REPORT</b></div>
                    <div class="subtitle">{{ $session }} ACADEMIC SESSION</div><br>
                    <div class="subtitle">{{ $term }} TERM BROADSHEET FOR {{ $classnamely }}</div>
                    @if($termEnds)
                    <div class="subtitle">TERM ENDS: {{ $termEnds }} &nbsp;|&nbsp; NEXT TERM BEGINS: {{ $nextTermBegins }}</div>
                    @endif
                </td>

                <td style="width: 10%;">
                    <img src="{{ asset('assets/img/logo.png') }}" class="logo">
                </td>
            </tr>
        </table>

        <br>

        <!-- Toolbar: search + export (hidden when printing) -->
        <div class="no-print" style="margin-bottom: 8px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
            <input type="text" id="studentSearch" placeholder="Search student by name..."
                oninput="filterStudents()"
                style="padding: 5px 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 12px; width: 220px;">
            <button onclick="exportToExcel()"
                style="padding: 5px 14px; background:#16a34a; color:#fff; border:none; border-radius:4px; font-size:12px; cursor:pointer; font-weight:600;">
                ⬇ Excel
            </button>
            <button onclick="exportToPDF()"
                style="padding: 5px 14px; background:#dc2626; color:#fff; border:none; border-radius:4px; font-size:12px; cursor:pointer; font-weight:600;">
                ⬇ PDF
            </button>
            <button onclick="window.print()"
                style="padding: 5px 14px; background:#2563eb; color:#fff; border:none; border-radius:4px; font-size:12px; cursor:pointer; font-weight:600;">
                🖨 Print
            </button>
        </div>

        <!-- COGNITIVE DOMAIN -->
        <table border="1" style="width: 100%; text-align: center; border-collapse: collapse;" id="broadsheetTable">
            <thead>

                <tr>
                    <th colspan="{{ count($availableSubjects) + 6 }}">REPORT SHEET</th>
                </tr>
                <tr>
                    <th>S/N</th>
                    <th>Student Name</th>
                    {{-- Loop for Subject Headers --}}
                    @foreach ($availableSubjects as $subject)
                        <th style="writing-mode: vertical-rl; text-orientation: mixed;">
                            {{ $subject }}
                        </th>
                    @endforeach
                    <th style="writing-mode: vertical-rl; text-orientation: mixed;">No of Subjects</th>
                    <th style="writing-mode: vertical-rl; text-orientation: mixed;">Total</th>
                    <th style="writing-mode: vertical-rl; text-orientation: mixed;">Average</th>
                    <th style="writing-mode: vertical-rl; text-orientation: mixed;">Position</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($broadsheet as $index => $student)
                    <tr class="student-row">
                        <td>{{ $loop->iteration }}</td>
                        {{-- Student Full Name --}}
                        <td class="student-name" style="text-align:left;">{{ $student->surname }} {{ $student->othername }}</td>

                        {{-- Item 11: Dynamic Subject Scores with color coding --}}
                        @foreach ($availableSubjects as $subject)
                            @php
                                $score = $student->$subject;
                                if ($isJSS) {
                                    if ($score >= 70)      $bg = 'background:#d4edda';
                                    elseif ($score >= 60)  $bg = 'background:#cce5ff';
                                    elseif ($score >= 50)  $bg = 'background:#fff3cd';
                                    elseif ($score >= 40)  $bg = 'background:#ffe0b2';
                                    else                   $bg = 'background:#f8d7da';
                                } else {
                                    if ($score >= 75)      $bg = 'background:#d4edda';
                                    elseif ($score >= 65)  $bg = 'background:#cce5ff';
                                    elseif ($score >= 50)  $bg = 'background:#fff3cd';
                                    elseif ($score >= 40)  $bg = 'background:#ffe0b2';
                                    else                   $bg = 'background:#f8d7da';
                                }
                            @endphp
                            <td style="{{ $score > 0 ? $bg : '' }}">{{ $score > 0 ? $score : '' }}</td>
                        @endforeach

                        {{-- Aggregated Totals --}}
                        <td>{{ $student->no_of_subjects }}</td>
                        <td>{{ number_format($student->total_score, 2) }}</td>
                        <td>{{ number_format($student->average_score, 2) }}</td>
                        <td>{{ $index + 1 }}</td>
                    </tr>
                @endforeach
            </tbody>


        </table>

        <script>
        function filterStudents() {
            var input = document.getElementById('studentSearch').value.toLowerCase();
            var rows = document.querySelectorAll('#broadsheetTable tbody .student-row');
            rows.forEach(function(row) {
                var name = row.querySelector('.student-name').textContent.toLowerCase();
                row.style.display = name.indexOf(input) > -1 ? '' : 'none';
            });
        }
        </script>
        <table border="1" style="width: 100%; text-align: center; border-collapse: collapse; margin-top: 20px;">
            <tbody>
                {{-- Row for Subject Averages --}}
                <tr style="font-weight: bold; background-color: #f0f0f0;">
                    <td></td>
                    <td>SUBJECT AVERAGES</td>
                    @foreach ($availableSubjects as $subject)
                        <td style="writing-mode: vertical-rl; text-orientation: mixed;">{{ $subject }} -
                            {{ number_format($subjectSummaries[$subject]['average'], 0) }}</td>
                    @endforeach
                </tr>

                {{-- Rows for Grade Distribution --}}
                @if($isJSS)
                    @php $gradeBands = ['A' => 'A (≥70)', 'B' => 'B (60–69)', 'C' => 'C (50–59)', 'P' => 'P (40–49)', 'F' => 'F (<40)'] @endphp
                @else
                    @php $gradeBands = ['A' => 'A (≥75)', 'B' => 'B (65–74)', 'C' => 'C (50–64)', 'P' => 'P (40–49)', 'F' => 'F (<40)'] @endphp
                @endif
                @foreach ($gradeBands as $key => $label)
                    <tr>
                        <td></td>
                        <td>{{ $label }}</td>
                        @foreach ($availableSubjects as $subject)
                            <td>{{ $subjectSummaries[$subject][$key] }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>

        <br>



    </div>

</body>

</html>

<script>
function exportToExcel() {
    var wb = XLSX.utils.book_new();
    var ws = XLSX.utils.table_to_sheet(document.getElementById('broadsheetTable'));
    XLSX.utils.book_append_sheet(wb, ws, '{{ $classnamely }}');
    XLSX.writeFile(wb, 'broadsheet-{{ Str::slug($classnamely) }}.xlsx');
}

function exportToPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a3' });
    doc.setFontSize(11);
    doc.text('{{ $classnamely }} — {{ $term }} Term Broadsheet ({{ $session }})', 14, 14);
    doc.autoTable({ html: '#broadsheetTable', startY: 20, styles: { fontSize: 7, cellPadding: 1 }, headStyles: { fillColor: [30, 64, 175] } });
    doc.save('broadsheet-{{ Str::slug($classnamely) }}.pdf');
}
</script>
