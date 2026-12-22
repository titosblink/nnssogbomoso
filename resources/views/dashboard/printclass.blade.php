<!DOCTYPE html>
<html>
<head>
    <title>Print All Results — {{ $classnamely }}</title>
    <link rel="shortcut icon" href="{{ asset('assets/img/logo.png') }}" type="image/x-icon" />
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&display=swap" rel="stylesheet">
    <style>
        .manuscript {
            font-family: 'Dancing Script', 'Brush Script MT', cursive;
            font-size: 17px; font-weight: 700; color: #111; letter-spacing: 0.5px; line-height: 1.3;
        }
        body { font-family: Arial, sans-serif; font-size: 11px; margin: 0; padding: 0; }
        .result-card { width: 1000px; margin: auto; border: 2px solid #000; padding: 5px; }
        table { width: 100%; border-collapse: collapse; }
        td, th { border: 1px solid #000; padding: 3px; text-align: center; }
        .no-border td { border: none; }
        .header-table td { border: none; }
        .logo { width: 80px; }
        .title { font-weight: bold; font-size: 16px; }
        .subtitle { font-size: 11px; }
        .section { background: #ddd; font-weight: bold; }
        .left { text-align: left; }
        .rotate { writing-mode: vertical-rl; transform: rotate(180deg); font-size: 10px; }
        .small { font-size: 10px; }
        .page-break { page-break-after: always; margin-bottom: 20px; }
        @media print {
            @page { size: A4 portrait; margin: 8mm 10mm; }

            .page-break { page-break-after: always; }
            .no-print   { display: none !important; }

            body {
                zoom: 0.9;
                padding: 0 !important;
                margin: 0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .result-card {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                box-sizing: border-box !important;
            }
        }
    </style>
</head>
<body>

<div class="no-print" style="background:#1e3a5f;color:#fff;padding:10px 20px;display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px;border-radius:6px;">
    <a href="/broadsheet" style="color:#93c5fd;font-size:13px;font-weight:600;text-decoration:none;">&#8592; Back to Broadsheet</a>
    <span style="font-size:13px;font-weight:700;">{{ $classnamely }} &mdash; Bulk Result Print</span>
    <button onclick="window.print()" style="padding:5px 16px;background:#16a34a;color:#fff;border:none;border-radius:4px;font-size:12px;cursor:pointer;font-weight:600;">🖨 Print All</button>
</div>

@php
    // Computed once — reused for every student's slip
    $_sigFile = \App\Models\Setting::get('commandant_signature', '');
    $_sigPath = $_sigFile ? public_path('signatures/' . $_sigFile) : null;
    $_hasSig  = $_sigPath && file_exists($_sigPath);
    $_sigUrl  = $_hasSig ? asset('signatures/' . $_sigFile) . '?v=' . filemtime($_sigPath) : null;

    $_te = \App\Models\Setting::get('term_ends', '');
    $_termEndsDisplay = '';
    if (!empty($_te)) {
        try { $_termEndsDisplay = \Carbon\Carbon::parse($_te)->format('d F, Y'); }
        catch (\Exception $e) { $_termEndsDisplay = $_te; }
    }
@endphp

@foreach($allStudents as $student)
@php
    $sid        = $student->id;
    $results    = isset($allAssessments[$sid]) ? $allAssessments[$sid] : collect();
    $psycho     = $allPsycho->get($sid);
    $fullname   = $student->surname . ' ' . $student->othername;
    $studid     = $student->studentid;
    $clas       = $student->clas;
    $ppt        = $student->passport;

    // Subject results (filter non-zero exam scores for display)
    $displayResults = $results->filter(fn($r) => $r->exam > 0);

    // Avg and overall position
    $avgScore = $displayResults->count() > 0 ? $displayResults->avg('total') : 0;
    $overallPos = $rankMap[$sid] ?? count($rankMap);
    $overallPositionOrdinal = $toOrdinal($overallPos);
@endphp

<div class="{{ !$loop->last ? 'page-break' : '' }} result-card">

    {{-- HEADER --}}
    <table class="header-table">
        <tr>
            <td style="width:10%;">
                <img src="{{ asset('assets/img/logo.png') }}" class="logo">
            </td>
            <td style="text-align:center;">
                <div class="title">NIGERIAN NAVY SECONDARY SCHOOL OGBOMOSO</div>
                <div class="subtitle">IRESA APA, PMB 4011 OGBOMOSO, OYO STATE</div>
                <div class="subtitle">
                    <b>{{ $isJSS ? 'JUNIOR' : 'SENIOR' }} SEC. SCH. TERMINAL REPORT FOR {{ $term }} TERM REPORT</b>
                </div>
                <div class="subtitle">TERM ENDS &nbsp;{{ $termEnds }}&nbsp; &nbsp;&nbsp; {{ $session }} SESSION</div>
                <div class="subtitle">NEXT TERM BEGINS &nbsp;{{ $nextTermBegins }}</div>
            </td>
            <td style="width:15%; text-align:center;">
                <img src="{{ $ppt ? asset('passport/' . $ppt) : asset('assets/img/passport.jpeg') }}"
                    alt="Passport" style="height:80px; width:80px; border-radius:50%;">
            </td>
        </tr>
    </table>

    <br>

    {{-- DETAILS --}}
    <table>
        <tr class="section">
            <td colspan="8">DETAILS:</td>
        </tr>
        <tr>
            <td colspan="4" class="left"><b>Name:</b> {{ $fullname }}</td>
            <td colspan="2" class="left"><b>Reg. No.:</b> {{ $studid }}</td>
            <td colspan="2" class="left"><b>Class:</b> {{ $clas }}</td>
        </tr>
        @if($isJSS)
        <tr>
            <td colspan="8" class="left"><b>Arm:</b> {{ $student->division ?? '' }}</td>
        </tr>
        <tr>
            <td colspan="2" class="left"><b>Average Scores:</b> {{ number_format($avgScore, 0) }}%</td>
            <td class="left"><b>Position:</b> {{ $overallPositionOrdinal }}</td>
            <td class="left"><i>out of</i> {{ $classSize }}</td>
            <td colspan="2" class="left"><b>House:</b> {{ $student->house ?? 'N/A' }}</td>
            <td colspan="2" class="left"><b>Gender:</b> {{ $student->gender ?? 'N/A' }}</td>
        </tr>
        @else
        <tr>
            <td colspan="2" class="left"><b>Arm:</b> {{ $student->division ?? '' }}</td>
            <td colspan="2" class="left"><b>Average Scores:</b> {{ number_format($avgScore, 0) }}%</td>
            <td colspan="2" class="left"><b>House:</b> {{ $student->house ?? 'N/A' }}</td>
            <td colspan="2" class="left"><b>Gender:</b> {{ $student->gender ?? 'N/A' }}</td>
        </tr>
        @endif
    </table>

    <br>

    {{-- COGNITIVE DOMAIN --}}
    <table>
        <tr class="section">
            <td colspan="{{ $term === '3RD' ? 11 : 9 }}">COGNITIVE DOMAIN</td>
        </tr>
        <tr>
            <th style="text-align:left;">Subjects</th>
            @if($term === '3RD')
            <th class="rotate">1st Term</th>
            <th class="rotate">2nd Term</th>
            @endif
            <th class="rotate">1st Test</th>
            <th class="rotate">2nd Test</th>
            <th class="rotate">Exam</th>
            <th class="rotate">{{ $term === '3RD' ? 'Average' : 'Total' }}</th>
            <th class="rotate">Grade</th>
            <th class="rotate">Subject Position</th>
            <th class="rotate">Class Average</th>
            <th>Remarks</th>
        </tr>
        @foreach ($displayResults as $result)
        <tr>
            <td class="left">{{ $result->subject }}</td>
            @if($term === '3RD')
            <td>{{ $result->firstterm }}</td>
            <td>{{ $result->secondterm }}</td>
            @endif
            <td>{{ $result->firsttest }}</td>
            <td>{{ $result->secondtest }}</td>
            <td>{{ $result->exam }}</td>
            <td>{{ $result->total }}</td>

            <td style="color: {{ 
    in_array($result->grade, ['F', 'P', 'F9']) ? 'red' : 
    (in_array($result->grade, ['A', 'B', 'C', 'A1', 'B2', 'B3', 'C4', 'C5', 'C6']) ? 'green' : 
    (in_array($result->grade, ['D7', 'E8']) ? 'orange' : 'black')) 
}}; font-weight: bold;">
    {{ $result->grade }}
</td>
            <td>{{ $result->sbjposi ?? 'N/A' }}</td>
            <td>{{ $result->classave ?? 'N/A' }}</td>
            
            <td style="color: {{ 
                in_array($result->grade, ['F', 'P', 'F9']) ? 'red' : 
                (in_array($result->grade, ['D7', 'E8']) ? 'red' : 'black')
            }}; font-weight: bold;">
                {{ $result->remark }}
            </td>
        </tr>
        @endforeach
    </table>

    <br>

    {{-- GRADE KEY --}}
    <table>
        <tr>
            <td class="small left">
                @if($isJSS)
                    <b>Grade:</b> &nbsp; A: 70 - 100 &nbsp;|&nbsp; B: 60 - 69 &nbsp;|&nbsp; C: 50 - 59 &nbsp;|&nbsp; P: 40 - 49 &nbsp;|&nbsp; F: 0 - 39
                @else
                    <b>Grade:</b> &nbsp; A1: 75 - 100 &nbsp;|&nbsp; B2: 70 - 74 &nbsp;|&nbsp; B3: 65 - 69 &nbsp;|&nbsp; C4: 60 - 64 &nbsp;|&nbsp; C5: 55 - 59 &nbsp;|&nbsp; C6: 50 - 54 &nbsp;|&nbsp; D7: 45 - 49 &nbsp;|&nbsp; E8: 40 - 44 &nbsp;|&nbsp; F9: 0 - 39
                @endif
            </td>
        </tr>
        <tr>
            <td class="small left">
                <b>Key to Ratings:</b> &nbsp; 5 - Maintains an Excellent Degree &nbsp; 4 - Maintains High Level &nbsp; 3 - Acceptance Level &nbsp; 2 - Shows Minimal Regard &nbsp; 1 - Has No Regard
            </td>
        </tr>
    </table>

    <br>

    {{-- AFFECTIVE & PSYCHOMOTOR DOMAIN --}}
    <table style="width:100%; border-collapse:collapse; font-size:11px;">
        <tr style="background:#ddd; font-weight:bold;">
            <td colspan="8" style="border:1px solid #000; text-align:center;">AFFECTIVE DOMAIN</td>
            <td colspan="2" style="border:1px solid #000; text-align:center;">PSYCHOMOTOR DOMAIN</td>
        </tr>
        <tr style="font-weight:bold;">
            <td colspan="2" style="border:1px solid #000; text-align:center;">Punctuality &amp; Regularity</td>
            <td colspan="6" style="border:1px solid #000; text-align:center;">Personality</td>
            <td colspan="2" style="border:1px solid #000; text-align:center;">Psychomotor Skills</td>
        </tr>
        <tr>
            <td style="border:1px solid #000;">Days Opened:</td>
            <td style="border:1px solid #000;">90</td>
            <td style="border:1px solid #000;">Punctuality:</td>
            <td style="border:1px solid #000;">{{ $psycho->punctuality ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Respect:</td>
            <td style="border:1px solid #000;">{{ $psycho->obedience ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Responsibility:</td>
            <td style="border:1px solid #000;">{{ $psycho->cooperation ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Fluency:</td>
            <td style="border:1px solid #000;">{{ $psycho->fluency ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="border:1px solid #000;">Days Present:</td>
            <td style="border:1px solid #000;">90</td>
            <td style="border:1px solid #000;">Neatness:</td>
            <td style="border:1px solid #000;">{{ $psycho->neatness ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Friendliness:</td>
            <td style="border:1px solid #000;">{{ $psycho->friendliness ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Attentiveness:</td>
            <td style="border:1px solid #000;">{{ $psycho->attentiveness ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Sports:</td>
            <td style="border:1px solid #000;">{{ $psycho->sports ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="border:1px solid #000;">Days Absent:</td>
            <td style="border:1px solid #000;"> Nil</td>
            <td style="border:1px solid #000;">Leadership:</td>
            <td style="border:1px solid #000;">{{ $psycho->leadership ?? 'N/A' }} 90</td>
            <td style="border:1px solid #000;">Obedience:</td>
            <td style="border:1px solid #000;">{{ $psycho->obedience ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Initiative:</td>
            <td style="border:1px solid #000;">{{ $psycho->initiative ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Cultural:</td>
            <td style="border:1px solid #000;">{{ $psycho->cultural ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="border:1px solid #000;"></td>
            <td style="border:1px solid #000;"></td>
            <td style="border:1px solid #000;">Demeanor:</td>
            <td style="border:1px solid #000;">{{ $psycho->demeanor ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Self-Control:</td>
            <td style="border:1px solid #000;">{{ $psycho->selfcontrol ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Organization:</td>
            <td style="border:1px solid #000;">{{ $psycho->organisation ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Technical:</td>
            <td style="border:1px solid #000;">{{ $psycho->technical ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="border:1px solid #000;"></td>
            <td style="border:1px solid #000;"></td>
            <td style="border:1px solid #000;">Honesty:</td>
            <td style="border:1px solid #000;">{{ $psycho->honesty ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Cooperation:</td>
            <td style="border:1px solid #000;">{{ $psycho->cooperation ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Perseverance:</td>
            <td style="border:1px solid #000;">{{ $psycho->perseverance ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Labour:</td>
            <td style="border:1px solid #000;">{{ $psycho->labour ?? 'N/A' }}</td>
        </tr>
    </table>

    <br>

    <table class="no-border">
        <tr>
            <td class="left">
                <b>Commandant's Comment:</b>
                <u>{{ $psycho->prin_comm ?? 'No comment yet.' }}</u>
            </td>
            <td class="left">
                <div style="display:flex;align-items:flex-end;gap:24px;flex-wrap:wrap;">
                    <div>
                        @if($_hasSig)
                        <img src="{{ $_sigUrl }}"
                            alt="Commandant Signature"
                            style="max-height:60px;max-width:200px;object-fit:contain;display:block;margin-bottom:2px;">
                        @else
                        <div style="border-bottom:1px solid #333;min-width:160px;height:48px;"></div>
                        @endif
                        <b>Signature</b>
                    </div>
                    <div>
                        <div class="manuscript" style="border-bottom:1px solid #333;min-width:130px;padding-bottom:2px;min-height:36px;display:flex;align-items:flex-end;">
                            {{ $_termEndsDisplay ?: '&nbsp;' }}
                        </div>
                        <b>Date</b>
                    </div>
                </div>
            </td>
        </tr>
        @if(!empty($psycho->classteacher_comment))
        <tr>
            <td colspan="2" class="left" style="padding-top:6px;">
                <b>Class Teacher's Comment:</b>
                <u>{{ $psycho->classteacher_comment }}</u>
            </td>
        </tr>
        @endif
    </table>

</div>
@endforeach

<script>
    window.onload = function () { window.print(); }
</script>
</body>
</html>
