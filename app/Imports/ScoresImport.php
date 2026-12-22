<?php
namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Models\Setting;

class ScoresImport implements ToCollection, WithHeadingRow
{
    public array  $errors  = [];
    public int    $saved   = 0;
    public int    $skipped = 0;
    protected string $session;
    protected string $term;

    public function __construct()
    {
        $this->session = Setting::get('session', '2025/2026');
        $this->term    = Setting::get('term', '1ST');
    }

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            $studentid  = trim($row['student_id'] ?? '');
            $subject    = trim($row['subject']    ?? '');
            $firsttest  = (int)($row['ca1'] ?? 0);
            $secondtest = (int)($row['ca2'] ?? 0);
            $exam       = (int)($row['exam'] ?? 0);

            if (!$studentid || !$subject) { $this->skipped++; continue; }

            $student = DB::table('students')->where('studentid', $studentid)->first();
            if (!$student) {
                $this->errors[] = "Student ID '$studentid' not found — skipped.";
                $this->skipped++;
                continue;
            }

            // Clamp scores
            $firsttest  = min($firsttest,  20);
            $secondtest = min($secondtest, 20);
            $exam       = min($exam, 60);
            $termTotal  = $firsttest + $secondtest + $exam;

            $existing = DB::table('assessment')
                ->where('studentid', $student->id)
                ->where('subject', $subject)
                ->first();

            $isJSS = str_starts_with(strtoupper($student->clas ?? ''), 'JSS');

            if ($this->term === '1ST') {
                $firstterm  = $termTotal;
                $newtotal   = $termTotal;
                $secondterm = $existing->secondterm ?? 0;
            } elseif ($this->term === '2ND') {
                $firstterm  = $existing->firstterm ?? 0;
                $secondterm = $termTotal;
                $newtotal   = $termTotal;
            } else {
                $firstterm  = $existing->firstterm  ?? 0;
                $secondterm = $existing->secondterm ?? 0;
                $newtotal   = round(($firstterm + $secondterm + $termTotal) / 3, 2);
            }

            if ($isJSS) {
                if ($newtotal >= 70) { $grade = 'A'; $remark = 'Excellent'; }
                elseif ($newtotal >= 60) { $grade = 'B'; $remark = 'Very Good'; }
                elseif ($newtotal >= 50) { $grade = 'C'; $remark = 'Good'; }
                elseif ($newtotal >= 40) { $grade = 'P'; $remark = 'Pass'; }
                else { $grade = 'F'; $remark = 'Fail'; }
            } else {
                if ($newtotal >= 75) { $grade = 'A1'; $remark = 'Excellent'; }
                elseif ($newtotal >= 70) { $grade = 'B2'; $remark = 'Very Good'; }
                elseif ($newtotal >= 65) { $grade = 'B3'; $remark = 'Good'; }
                elseif ($newtotal >= 60) { $grade = 'C4'; $remark = 'Credit'; }
                elseif ($newtotal >= 55) { $grade = 'C5'; $remark = 'Credit'; }
                elseif ($newtotal >= 50) { $grade = 'C6'; $remark = 'Credit'; }
                elseif ($newtotal >= 45) { $grade = 'D7'; $remark = 'Pass'; }
                elseif ($newtotal >= 40) { $grade = 'E8'; $remark = 'Pass'; }
                else { $grade = 'F9'; $remark = 'Fail'; }
            }

            $data = [
                'firsttest' => $firsttest, 'secondtest' => $secondtest, 'exam' => $exam,
                'firstterm' => $firstterm, 'secondterm' => $secondterm,
                'total' => $newtotal, 'grade' => $grade, 'remark' => $remark,
                'session' => $this->session, 'updated_at' => now(),
            ];

            if ($existing) {
                DB::table('assessment')->where('studentid', $student->id)->where('subject', $subject)->update($data);
            } else {
                $data['studentid'] = $student->id;
                $data['subject']   = $subject;
                $data['created_at'] = now();
                DB::table('assessment')->insert($data);
            }
            $this->saved++;
        }
    }
}
