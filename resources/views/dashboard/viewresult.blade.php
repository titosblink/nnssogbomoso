<!DOCTYPE html>
<html>
<head>
    <title>Report Sheet</title>
    <link rel="shortcut icon" href="{{ asset('assets/img/logo.png') }}" type="image/x-icon" />
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&display=swap" rel="stylesheet">
    <style>
    * {
        font-weight: 700 !important;
    }

    html, body {
        font-family: Arial, sans-serif !important;
        font-size: 11px;
        font-weight: 700 !important;
        color: #111;
    }

    body * {
        font-weight: 700 !important;
    }

    .manuscript {
        font-family: 'Dancing Script', 'Brush Script MT', cursive !important;
        font-size: 17px;
        font-weight: 700 !important;
        color: #111;
        letter-spacing: 0.5px;
        line-height: 1.3;
    }

    .container {
        width: 1000px;
        margin: auto;
        border: 2px solid #000;
        padding: 5px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td, th {
        border: 1px solid #000;
        padding: 3px;
        text-align: center;
        font-weight: 700 !important;
    }

    .no-border td,
    .header-table td {
        border: none;
    }

    .logo {
        width: 80px;
    }

    .title {
        font-weight: 700 !important;
        font-size: 16px;
    }

    .subtitle {
        font-size: 11px;
        font-weight: 700 !important;
    }

    .section {
        background: #ddd;
        font-weight: 700 !important;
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

    .doc-cards {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin: 6px 0;
    }

    .doc-card {
        border: 1px solid #ccc;
        border-radius: 6px;
        padding: 8px 12px;
        min-width: 200px;
        flex: 1;
        background: #f8faff;
    }

    .doc-card-label {
        font-size: 9px;
        font-weight: 700 !important;
        text-transform: uppercase;
        letter-spacing: .5px;
        color: #555;
        margin-bottom: 3px;
    }

    .doc-card-title {
        font-size: 11px;
        font-weight: 700 !important;
        color: #1a3a7a;
        margin-bottom: 4px;
    }

    .doc-card-link {
        font-size: 11px;
        color: #1d4ed8;
        font-weight: 700 !important;
        text-decoration: none;
    }

    .doc-print-note {
        font-size: 10px;
        color: #555;
        display: none;
        font-weight: 700 !important;
    }

    input, select, button, textarea, label, a, span, div, p, b, strong, i, u {
        font-weight: 700 !important;
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 8mm 10mm;
        }

        *,
        *::before,
        *::after {
            font-weight: 700 !important;
        }

        .no-print {
            display: none !important;
        }

        .doc-card-link {
            display: none !important;
        }

        .doc-print-note {
            display: block !important;
        }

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
<div class="no-print" style="background:#1e3a5f;color:#fff;padding:10px 20px;display:flex;align-items:center;gap:16px;margin-bottom:12px;border-radius:6px;flex-wrap:wrap;">
    <a href="javascript:history.back()" style="color:#93c5fd;font-size:13px;font-weight:600;text-decoration:none;">&#8592; Back</a>
    <span style="font-size:13px;font-weight:700;">{{ $fullname }} &mdash; Result Slip</span>
    <div style="margin-left:auto;display:flex;align-items:center;gap:8px;">
        <label style="font-size:12px;color:#cbd5e1;">Session:</label>
        <select id="sessionSelect" style="padding:4px 8px;border-radius:4px;font-size:12px;border:none;background:#334155;color:#fff;">
            @foreach($availableSessions as $sess)
            <option value="{{ $sess }}" {{ $sess === $selectedSession ? 'selected' : '' }}>{{ $sess }}</option>
            @endforeach
        </select>
        <button onclick="switchSession()" style="padding:4px 12px;background:#3b82f6;color:#fff;border:none;border-radius:4px;font-size:12px;cursor:pointer;font-weight:600;">View</button>
    </div>
    <button onclick="window.print()" style="padding:4px 12px;background:#16a34a;color:#fff;border:none;border-radius:4px;font-size:12px;cursor:pointer;font-weight:600;">&#128424; Print</button>
    <a href="{{ route('result.slip', $id) }}" target="_blank" style="padding:4px 12px;background:#dc2626;color:#fff;border:none;border-radius:4px;font-size:12px;cursor:pointer;font-weight:600;text-decoration:none;">&#8595; Download PDF</a>
</div>
<div class="container">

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
            <td colspan="8" class="left"><b>Arm:</b> {{ $Students->division ?? '' }}</td>
        </tr>
        <tr>
            <td colspan="2" class="left"><b>Average Scores:</b> {{ number_format($StudentsResult->where('exam', '>', 0)->avg('total') ?? 0, 0) }}%</td>
            <td class="left"><b>Position:</b> {{ $overallPositionOrdinal }}</td>
            <td class="left"><i>out of</i> {{ $classSize }}</td>
            <td colspan="2" class="left"><b>House:</b> {{ $Students->house ?? 'N/A' }}</td>
            <td colspan="2" class="left"><b>Gender:</b> {{ $Students->gender ?? 'N/A' }}</td>
        </tr>
        @else
        <tr>
            <td colspan="2" class="left"><b>Arm:</b> {{ $Students->division ?? '' }}</td>
            <td colspan="2" class="left"><b>Average Scores:</b> {{ number_format($StudentsResult->where('exam', '>', 0)->avg('total') ?? 0, 0) }}%</td>
            <td colspan="2" class="left"><b>House:</b> {{ $Students->house ?? 'N/A' }}</td>
            <td colspan="2" class="left"><b>Gender:</b> {{ $Students->gender ?? 'N/A' }}</td>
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
        @foreach ($StudentsResult->where('exam', '>', 0) as $result)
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
            <td>{{ $result->subject_position }}</td>
            <td>{{ $result->classave }}</td>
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
            {{-- Item 7: Use days_opened from psychomotor --}}
            <td style="border:1px solid #000;">{{ $Psychomotor->days_opened ?? 0 }}</td>
            <td style="border:1px solid #000;">Punctuality:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->punctuality ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Respect:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->obedience ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Responsibility:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->cooperation ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Fluency:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->fluency ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="border:1px solid #000;">Days Present:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->attendance ?? 0 }}</td>
            <td style="border:1px solid #000;">Neatness:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->neatness ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Friendliness:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->friendliness ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Attentiveness:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->attentiveness ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Sports:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->sports ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="border:1px solid #000;">Days Absent:</td>
            {{-- Item 7: Compute days absent from days_opened - attendance --}}
            <td style="border:1px solid #000;">{{ ($Psychomotor->days_opened ?? 0) - ($Psychomotor->attendance ?? 0) }}</td>
            <td style="border:1px solid #000;">Leadership:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->leadership ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Obedience:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->obedience ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Initiative:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->initiative ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Cultural:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->cultural ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="border:1px solid #000;"></td>
            <td style="border:1px solid #000;"></td>
            <td style="border:1px solid #000;">Demeanor:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->demeanor ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Self-Control:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->selfcontrol ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Organization:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->organisation ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Technical:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->technical ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="border:1px solid #000;"></td>
            <td style="border:1px solid #000;"></td>
            <td style="border:1px solid #000;">Honesty:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->honesty ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Cooperation:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->cooperation ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Perseverance:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->perseverance ?? 'N/A' }}</td>
            <td style="border:1px solid #000;">Labour:</td>
            <td style="border:1px solid #000;">{{ $Psychomotor->labour ?? 'N/A' }}</td>
        </tr>
    </table>

    <br>

    <table class="no-border">
        <tr>
            <td class="left">
                <b>Commandant's Comment:</b>
                <u>{{ $Psychomotor->prin_comm ?? 'No comment yet.' }}</u>
            </td>
            <td class="left">
                @php
                    $sigFile = \App\Models\Setting::get('commandant_signature', '');
                    $sigPath = $sigFile ? public_path('signatures/' . $sigFile) : null;
                    $hasSig  = $sigPath && file_exists($sigPath);

                    // Format term-ends date in manuscript form
                    $termEndsDisplay = '';
                    if (!empty($termEnds)) {
                        try {
                            $termEndsDisplay = \Carbon\Carbon::parse($termEnds)->format('d F, Y');
                        } catch (\Exception $e) {
                            $termEndsDisplay = $termEnds;
                        }
                    }
                @endphp
                <div style="display:flex;align-items:flex-end;gap:28px;flex-wrap:wrap;">

                    {{-- Signature --}}
                    <div>
                        @if($hasSig)
                        <img src="{{ asset('signatures/' . $sigFile) }}?v={{ filemtime($sigPath) }}"
                            alt="Commandant Signature"
                            style="max-height:60px;max-width:200px;object-fit:contain;display:block;margin-bottom:2px;">
                        @else
                        <div style="border-bottom:1px solid #333;min-width:180px;height:48px;"></div>
                        @endif
                        <b>Signature</b>
                    </div>

                    {{-- Term-ends date in manuscript style --}}
                    <div>
                        <div class="manuscript" style="border-bottom:1px solid #333;min-width:140px;padding-bottom:2px;min-height:36px;display:flex;align-items:flex-end;">
                            {{ $termEndsDisplay ?: '&nbsp;' }}
                        </div>
                        <b>Date</b>
                    </div>

                </div>
            </td>
        </tr>
        {{-- Item 6: Class Teacher's Comment --}}
        @if(!empty($Psychomotor->classteacher_comment))
        <tr>
            <td colspan="2" class="left" style="padding-top:6px;">
                <b>Class Teacher's Comment:</b>
                <u>{{ $Psychomotor->classteacher_comment }}</u>
            </td>
        </tr>
        @endif
    </table>

    {{-- CLASS DOCUMENTS (invoice, assignment, newsletter) --}}
    @if(isset($classDocuments) && $classDocuments->isNotEmpty())
    <br>
    @php
        $typeLabels = [
            'invoice'    => 'School Fees Invoice (Next Term)',
            'assignment' => 'Assignment',
            'newsletter' => 'Newsletter',
        ];
        $typeBg = [
            'invoice'    => '#f0fff4',
            'assignment' => '#eff6ff',
            'newsletter' => '#faf5ff',
        ];
        $typeBorder = [
            'invoice'    => '#86efac',
            'assignment' => '#93c5fd',
            'newsletter' => '#c4b5fd',
        ];
        $typeLabelColor = [
            'invoice'    => '#15803d',
            'assignment' => '#1d4ed8',
            'newsletter' => '#7c3aed',
        ];
    @endphp
    <table style="border:none;">
        <tr>
            <td style="border:none; padding:0;">
                <div style="background:#1e3a5f; color:#fff; font-weight:bold; font-size:11px; padding:5px 8px; border-radius:4px 4px 0 0; letter-spacing:.3px;">
                    DOCUMENTS FOR {{ strtoupper($clas) }} &mdash; {{ $term }} TERM {{ $session }} SESSION
                </div>
                <div class="doc-cards" style="border:1px solid #c3d4f0; border-top:none; border-radius:0 0 4px 4px; padding:8px; background:#fff;">
                    @foreach($classDocuments as $doc)
                    <div class="doc-card" style="background:{{ $typeBg[$doc->type] ?? '#f8f8f8' }}; border-color:{{ $typeBorder[$doc->type] ?? '#ddd' }};">
                        <div class="doc-card-label" style="color:{{ $typeLabelColor[$doc->type] ?? '#555' }};">
                            {{ $typeLabels[$doc->type] ?? ucfirst($doc->type) }}
                        </div>
                        <div class="doc-card-title">{{ $doc->title }}</div>
                        <a href="{{ route('document.download', $doc->id) }}"
                           class="doc-card-link"
                           style="color:{{ $typeLabelColor[$doc->type] ?? '#1d4ed8' }};">
                           &#8595; Download
                        </a>
                        <span class="doc-print-note">{{ $doc->original_name }}</span>
                    </div>
                    @endforeach
                </div>
            </td>
        </tr>
    </table>
    @endif

</div>
<script>
function switchSession() {
    var sess = document.getElementById('sessionSelect').value;
    var url  = '{{ url("/viewresult/{$id}") }}';
    window.location.href = url + '?session=' + encodeURIComponent(sess);
}
</script>
</body>
</html>
