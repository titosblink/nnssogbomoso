<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $fullname }} &mdash; Result Slip &mdash; {{ $term }} Term {{ $currentSession }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&display=swap" rel="stylesheet">
    <style>
        .manuscript {
            font-family: 'Dancing Script', 'Brush Script MT', cursive;
            font-size: 17px; font-weight: 700; color: #111; letter-spacing: 0.5px; line-height: 1.3;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { font-family: Arial, sans-serif; font-size: 11px; color: #000; background: #fff; padding: 20px; }
        .container { width: 960px; margin: auto; border: 2px solid #000; padding: 6px; }

        table { width: 100%; border-collapse: collapse; }
        td, th { border: 1px solid #000; padding: 3px; text-align: center; }
        .no-border td { border: none; }
        .header-table td { border: none; }
        .logo { width: 80px; }
        .title { font-weight: bold; font-size: 15px; }
        .subtitle { font-size: 11px; }
        .section { background: #ddd; font-weight: bold; }
        .left { text-align: left; }
        .rotate { writing-mode: vertical-rl; transform: rotate(180deg); font-size: 10px; }
        .small { font-size: 10px; }

        /* Print bar */
        .print-bar {
            display: flex; align-items: center; justify-content: space-between;
            background: #1e3a5f; color: #fff; padding: 10px 16px;
            border-radius: 8px; margin-bottom: 16px;
        }
        .print-bar strong { font-size: 13px; }
        .print-bar p { font-size: 11px; opacity: .8; margin-top: 2px; }
        .print-btn {
            display: inline-flex; align-items: center; gap: 6px;
            background: #fff; color: #1e3a5f; border: none;
            padding: 7px 16px; font-size: 11px; font-weight: 700;
            border-radius: 6px; cursor: pointer;
        }

        @media print {
            @page { size: A4 portrait; margin: 8mm 10mm; }

            .print-bar { display: none !important; }

            body {
                zoom: 0.9;
                padding: 0 !important;
                margin: 0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .container {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                box-sizing: border-box !important;
            }
        }
    </style>
</head>
<body>

    {{-- Print bar --}}
    <div class="print-bar">
        <div>
            <strong>{{ $fullname }} &mdash; Result Slip</strong>
            <p>{{ $term }} Term &nbsp;&middot;&nbsp; {{ $currentSession }} Session &nbsp;&middot;&nbsp; {{ $student->clas }}</p>
        </div>
        <button class="print-btn" onclick="window.print()">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="6 9 6 2 18 2 18 9"/>
                <path d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/>
                <rect x="6" y="14" width="12" height="8"/>
            </svg>
            Print / Save as PDF
        </button>
    </div>

<div class="container">

    {{-- HEADER --}}
    <table class="header-table">
        <tr>
            <td style="width:10%;">
                <img src="{{ asset('assets/img/logo.png') }}" class="logo" alt="Logo">
            </td>
            <td style="text-align:center;">
                <div class="title">NIGERIAN NAVY SECONDARY SCHOOL OGBOMOSO</div>
                <div class="subtitle">IRESA APA, PMB 4011 OGBOMOSO, OYO STATE</div>
                <div class="subtitle">
                    <b>{{ $isJSS ? 'JUNIOR' : 'SENIOR' }} SEC. SCH. TERMINAL REPORT FOR {{ $term }} TERM</b>
                </div>
                @if($termEnds)
                <div class="subtitle">TERM ENDS &nbsp;{{ $termEnds }}
                    @if($nextTermBegins) &nbsp;&nbsp; NEXT TERM BEGINS &nbsp;{{ $nextTermBegins }}@endif
                </div>
                @endif
                <div class="subtitle">{{ $currentSession }} SESSION</div>
            </td>
            <td style="width:15%; text-align:center;">
                <img src="{{ $student->passport ? asset('passport/' . $student->passport) : asset('assets/img/passport.jpeg') }}"
                    alt="Passport" style="height:80px;width:80px;border-radius:50%;object-fit:cover;">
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
            <td colspan="2" class="left"><b>Reg. No.:</b> {{ $student->studentid }}</td>
            <td colspan="2" class="left"><b>Class:</b> {{ $student->clas }}</td>
        </tr>
        @if($isJSS)
        <tr>
            <td colspan="8" class="left"><b>Arm:</b> {{ $student->division ?? '' }}</td>
        </tr>
        <tr>
            <td colspan="2" class="left"><b>Average:</b> {{ number_format($results->where('exam', '>', 0)->avg('total') ?? 0, 0) }}%</td>
            <td class="left"><b>Position:</b> {{ $posOrdinal }}</td>
            <td class="left"><i>out of</i> {{ $classSize }}</td>
            <td colspan="2" class="left"><b>House:</b> {{ $student->house ?? 'N/A' }}</td>
            <td colspan="2" class="left"><b>Gender:</b> {{ $student->gender ?? 'N/A' }}</td>
        </tr>
        @else
        <tr>
            <td colspan="2" class="left"><b>Arm:</b> {{ $student->division ?? '' }}</td>
            <td colspan="2" class="left"><b>Average:</b> {{ number_format($results->where('exam', '>', 0)->avg('total') ?? 0, 0) }}%</td>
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
            <th class="left">Subjects</th>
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
        @foreach($results->where('exam', '>', 0) as $result)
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
            <td style="font-weight:bold;color:{{ in_array($result->grade, ['F','P','F9']) ? 'red' : (in_array($result->grade, ['A','B','C','A1','B2','B3','C4','C5','C6']) ? 'green' : (in_array($result->grade, ['D7','E8']) ? 'orange' : 'black')) }};">
                {{ $result->grade }}
            </td>
            <td>{{ $result->sbjposi ?? '—' }}</td>
            <td>{{ $result->classave }}</td>
            <td style="color:{{ in_array($result->grade, ['F','P','F9','D7','E8']) ? 'red' : 'black' }};font-weight:bold;">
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
                    <b>Grade:</b> &nbsp; A: 70–100 &nbsp;|&nbsp; B: 60–69 &nbsp;|&nbsp; C: 50–59 &nbsp;|&nbsp; P: 40–49 &nbsp;|&nbsp; F: 0–39
                @else
                    <b>Grade:</b> &nbsp; A1: 75–100 &nbsp;|&nbsp; B2: 70–74 &nbsp;|&nbsp; B3: 65–69 &nbsp;|&nbsp; C4: 60–64 &nbsp;|&nbsp; C5: 55–59 &nbsp;|&nbsp; C6: 50–54 &nbsp;|&nbsp; D7: 45–49 &nbsp;|&nbsp; E8: 40–44 &nbsp;|&nbsp; F9: 0–39
                @endif
            </td>
        </tr>
        <tr>
            <td class="small left">
                <b>Key to Ratings:</b> &nbsp; 5 - Excellent &nbsp; 4 - High Level &nbsp; 3 - Acceptable &nbsp; 2 - Minimal &nbsp; 1 - No Regard
            </td>
        </tr>
    </table>

    <br>

    {{-- AFFECTIVE & PSYCHOMOTOR DOMAIN --}}
    <table style="width:100%;border-collapse:collapse;font-size:11px;">
        <tr style="background:#ddd;font-weight:bold;">
            <td colspan="8" style="border:1px solid #000;text-align:center;">AFFECTIVE DOMAIN</td>
            <td colspan="2" style="border:1px solid #000;text-align:center;">PSYCHOMOTOR DOMAIN</td>
        </tr>
        <tr style="font-weight:bold;">
            <td colspan="2" style="border:1px solid #000;text-align:center;">Punctuality &amp; Regularity</td>
            <td colspan="6" style="border:1px solid #000;text-align:center;">Personality</td>
            <td colspan="2" style="border:1px solid #000;text-align:center;">Psychomotor Skills</td>
        </tr>
        <tr>
            <td style="border:1px solid #000;">Days Opened:</td>
            <td style="border:1px solid #000;">{{ $psycho->days_opened ?? 0 }}</td>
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
            <td style="border:1px solid #000;">{{ $psycho->attendance ?? 0 }}</td>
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
            <td style="border:1px solid #000;">{{ ($psycho->days_opened ?? 0) - ($psycho->attendance ?? 0) }}</td>
            <td style="border:1px solid #000;">Leadership:</td>
            <td style="border:1px solid #000;">{{ $psycho->leadership ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Obedience:</td>
            <td style="border:1px solid #000;">{{ $psycho->obedience ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Initiative:</td>
            <td style="border:1px solid #000;">{{ $psycho->initiative ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Cultural:</td>
            <td style="border:1px solid #000;">{{ $psycho->cultural ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="border:1px solid #000;"></td><td style="border:1px solid #000;"></td>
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
            <td style="border:1px solid #000;"></td><td style="border:1px solid #000;"></td>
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

    {{-- COMMENTS & SIGNATURE --}}
    <table class="no-border">
        <tr>
            <td class="left" style="width:60%;">
                <b>Commandant's Comment:</b>
                <u>{{ $psycho->prin_comm ?? 'No comment yet.' }}</u>
            </td>
            <td class="left" style="width:40%;">
                @php
                    $termEndsDisplay = '';
                    if (!empty($termEnds)) {
                        try { $termEndsDisplay = \Carbon\Carbon::parse($termEnds)->format('d F, Y'); }
                        catch (\Exception $e) { $termEndsDisplay = $termEnds; }
                    }
                @endphp
                <div style="display:flex;align-items:flex-end;gap:24px;flex-wrap:wrap;">
                    <div>
                        @if($hasSig)
                        <img src="{{ $sigUrl }}" alt="Commandant Signature"
                            style="max-height:65px;max-width:220px;object-fit:contain;display:block;margin-bottom:3px;">
                        @else
                        <div style="border-bottom:1px solid #333;min-width:160px;height:48px;"></div>
                        @endif
                        <b>Signature</b>
                    </div>
                    <div>
                        <div class="manuscript" style="border-bottom:1px solid #333;min-width:130px;padding-bottom:2px;min-height:36px;display:flex;align-items:flex-end;">
                            {{ $termEndsDisplay ?: '&nbsp;' }}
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

    <br>
    <div style="text-align:center;font-size:9px;color:#555;border-top:1px solid #ccc;padding-top:4px;">
        Nigerian Navy Secondary School, Ogbomoso &nbsp;&middot;&nbsp;
        {{ $term }} Term &nbsp;&middot;&nbsp; {{ $currentSession }} Session &nbsp;&middot;&nbsp;
        Printed: {{ now()->format('d F Y') }}
    </div>

</div>
</body>
</html>
