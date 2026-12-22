<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\StudentsImport;

use App\Models\Users as Users;
use App\Models\Classes as Classes;
use App\Models\Arms as Arms;
use App\Models\Divisions as Divisions;
use App\Models\Houses as Houses;
use App\Models\Subjects as Subjects;
use App\Models\Students as Students;
use App\Models\Psychomotor as Psychomotor;
use App\Models\Setting;
use Hash;
use File;
use Auth;
use DB;

class StudentController extends Controller
{
    public function uploadStudent(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,csv'
        ]);

        try {
            Excel::import(new StudentsImport, $request->file('excel_file'));

            return back()->with('success', 'Students Imported Successfully!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function uploadPassport(Request $request)
    {
        try {
            $request->validate([
                'passport' => 'required|image|mimes:jpg,jpeg,png|max:2048'
            ]);

            if ($request->hasFile('passport')) {
                $file = $request->file('passport');
                $filename = time() . '.' . $file->extension();

                $file->move(public_path('passport'), $filename);

                // Update student record
                Students::where('id', $request->student_id)
                    ->update(['passport' => $filename]);

                return back()->with('success', 'Passport uploaded successfully');
            }

            return back()->with('error', 'No file selected');
        } catch (\Exception $e) {
            return back()->with('error', 'Error uploading passport');
        }
    }

    public function storestudent(Request $request)
    {
        try {

            $idi = $request->idi;
            $user = auth()->user();

            $student = DB::table('students')->where('id', $idi)->first();

            $isAdmin = $user->status === 'Admin';
            $isClassTeacher = false;
            if (!$isAdmin && $student) {
                $ct = DB::table('classteach_user')->where('techears', $user->id)->first();
                if ($ct) {
                    $class = DB::table('classes')->where('id', $ct->ClassId)->first();
                    $isClassTeacher = $class && $class->name === $student->clas;
                }
            }
            if (!$isAdmin && !$isClassTeacher) {
                abort(403);
            }

            if ($student) {

                $data = [];

                // Check studentid uniqueness (excluding current record)
                if ($request->studentid !== null && $request->studentid !== '') {
                    $duplicate = DB::table('students')
                        ->where('studentid', $request->studentid)
                        ->where('id', '!=', $idi)
                        ->exists();
                    if ($duplicate) {
                        return back()->with('error', 'That Student ID is already taken by another student.');
                    }
                    $data['studentid'] = $request->studentid;
                }

                // Update only if not empty
                $fields = [
                    'surname',
                    'othername',
                    'firstname',
                    'lastname',
                    'dob',
                    'states',
                    'lga',
                    'place_of_birth',
                    'parent_address',
                    'parent_phone',
                    'house',
                    'division',
                    'clas',
                    'gender',
                ];

                foreach ($fields as $field) {
                    if ($request->$field !== null && $request->$field !== '') {
                        $data[$field] = $request->$field;
                    }
                }

                // special case
                if ($request->parent_status !== null && $request->parent_status !== '') {
                    $data['parent'] = $request->parent_status;
                }

                $data['updated_at'] = now();

                if (!empty($data)) {
                    DB::table('students')
                        ->where('id', $idi)
                        ->update($data);
                }

            } else {

                DB::table('students')->insert([
                    'firstname' => $request->firstname,
                    'lastname' => $request->lastname,
                    'dob' => $request->dob,
                    'states' => $request->states,
                    'lga' => $request->lga,
                    'place_of_birth' => $request->place_of_birth,
                    'parent_address' => $request->parent_address,
                    'parent_phone' => $request->parent_phone,
                    'house' => $request->house,
                    'division' => $request->division,
                    'parent' => $request->parent_status,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return redirect()->route('studentdata', $idi)->with('success', 'Student saved successfully!');

        } catch (\Exception $e) {
            return redirect()->route('students')->with('error', 'Error saving student');
        }
    }

    public function storepsycho(Request $request)
    {
        try {

            $idi = $request->idi;

            // Use studentid consistently
            $existing = DB::table('psychomotor')->where('studentid', $idi)->first();

            if ($existing) {

                $data = [];

                $psychoFields = [
                    'punctuality', 'leadership', 'demeanor', 'honesty', 'friendliness',
                    'obedience', 'cooperation', 'selfcontrol', 'attentiveness', 'initiative',
                    'organisation', 'perseverance', 'fluency', 'sports', 'cultural',
                    'technical', 'labour', 'attendance', 'prin_comm', 'neatness',
                ];

                foreach ($psychoFields as $f) {
                    if ($request->$f !== null && $request->$f !== '') {
                        $data[$f] = $request->$f;
                    }
                }

                // Item 6: Class teacher comment
                if ($request->classteacher_comment !== null) {
                    $data['classteacher_comment'] = $request->classteacher_comment;
                }

                // Item 7: Days opened
                if ($request->days_opened !== null && $request->days_opened !== '') {
                    $data['days_opened'] = (int)$request->days_opened;
                }

                $data['updated_at'] = now();

                if (!empty($data)) {
                    DB::table('psychomotor')
                        ->where('studentid', $idi)
                        ->update($data);
                }

            } else {

                // INSERT
                DB::table('psychomotor')->insert([
                    'studentid'            => $idi,
                    'punctuality'          => $request->punctuality,
                    'cooperation'          => $request->cooperation,
                    'leadership'           => $request->leadership,
                    'demeanor'             => $request->demeanor,
                    'honesty'              => $request->honesty,
                    'friendliness'         => $request->friendliness,
                    'obedience'            => $request->obedience,
                    'selfcontrol'          => $request->selfcontrol,
                    'attentiveness'        => $request->attentiveness,
                    'initiative'           => $request->initiative,
                    'organisation'         => $request->organisation,
                    'perseverance'         => $request->perseverance,
                    'fluency'              => $request->fluency,
                    'sports'               => $request->sports,
                    'cultural'             => $request->cultural,
                    'technical'            => $request->technical,
                    'labour'               => $request->labour,
                    'attendance'           => $request->attendance,
                    'prin_comm'            => $request->prin_comm,
                    'neatness'             => $request->neatness,
                    'classteacher_comment' => $request->classteacher_comment ?? null, // Item 6
                    'days_opened'          => (int)($request->days_opened ?? 0),       // Item 7
                    'created_at'           => now(),
                    'updated_at'           => now(),
                ]);
            }

            return back()->with('success', 'Record saved successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Error saving record: ' . $e->getMessage());
        }
    }


    public function storesassessment(Request $request)
    {
        try {
            // Item 2: Result locking check
            $isLocked = Setting::get('term_locked', '0') === '1';
            $isAdmin  = auth()->user()->status === 'Admin';
            if ($isLocked && !$isAdmin) {
                return back()->with('error', 'Results are currently locked by the Admin.');
            }

            $studentId      = $request->idi;
            $currentSession = Setting::get('session', '2025/2026');
            $term           = Setting::get('term', '1ST');

            $studentClass = DB::table('students')->where('id', $studentId)->value('clas') ?? '';
            $isJSS = str_starts_with(strtoupper($studentClass), 'JSS');

            foreach ($request->subject as $index => $subject) {
                $existing = DB::table('assessment')
                    ->where('studentid', $studentId)
                    ->where('subject', $subject)
                    ->first();

                $data = [];

                if (isset($request->firsttest[$index]) && $request->firsttest[$index] !== '') {
                    $val = (int)$request->firsttest[$index];
                    if ($val > 20) return back()->with('error', "CA1 score for subject '$subject' exceeds maximum of 20.")->withInput();
                    $data['firsttest'] = max(0, $val);
                }
                if (isset($request->secondtest[$index]) && $request->secondtest[$index] !== '') {
                    $val = (int)$request->secondtest[$index];
                    if ($val > 20) return back()->with('error', "CA2 score for subject '$subject' exceeds maximum of 20.")->withInput();
                    $data['secondtest'] = max(0, $val);
                }
                if (isset($request->exams[$index]) && $request->exams[$index] !== '') {
                    $val = (int)$request->exams[$index];
                    if ($val > 60) return back()->with('error', "Exam score for subject '$subject' exceeds maximum of 60.")->withInput();
                    $data['exam'] = max(0, $val);
                }

                // sbjposi and classave are now auto-computed, skip manual input
                // (kept for backward compat if passed)
                if (isset($request->sbjposi[$index]) && $request->sbjposi[$index] !== '') {
                    $data['sbjposi'] = $request->sbjposi[$index];
                }
                if (isset($request->classave[$index]) && $request->classave[$index] !== '') {
                    $data['classave'] = $request->classave[$index];
                }

                if (empty($data)) continue;

                $ft = (int)($data['firsttest']  ?? ($existing->firsttest  ?? 0));
                $st = (int)($data['secondtest'] ?? ($existing->secondtest ?? 0));
                $ex = (int)($data['exam']       ?? ($existing->exam       ?? 0));
                $termTotal = $ft + $st + $ex;

                // Term-aware total and carry-forward
                if ($term === '1ST') {
                    $data['firstterm'] = $termTotal;
                    $newtotal = $termTotal;
                } elseif ($term === '2ND') {
                    $data['secondterm'] = $termTotal;
                    $newtotal = $termTotal;
                } else { // 3RD — cumulative average of all three terms
                    $firstterm  = $existing->firstterm  ?? 0;
                    $secondterm = $existing->secondterm ?? 0;
                    $newtotal   = round(($firstterm + $secondterm + $termTotal) / 3, 2);
                }

                $data['total'] = $newtotal;

                if ($isJSS) {
                    if ($newtotal >= 70)      { $gradess = 'A';  $remarkss = 'Excellent'; }
                    elseif ($newtotal >= 60)  { $gradess = 'B';  $remarkss = 'Very Good'; }
                    elseif ($newtotal >= 50)  { $gradess = 'C';  $remarkss = 'Good'; }
                    elseif ($newtotal >= 40)  { $gradess = 'P';  $remarkss = 'Pass'; }
                    else                      { $gradess = 'F';  $remarkss = 'Fail'; }
                } else {
                    if ($newtotal >= 75)      { $gradess = 'A1'; $remarkss = 'Excellent'; }
                    elseif ($newtotal >= 70)  { $gradess = 'B2'; $remarkss = 'Very Good'; }
                    elseif ($newtotal >= 65)  { $gradess = 'B3'; $remarkss = 'Good'; }
                    elseif ($newtotal >= 60)  { $gradess = 'C4'; $remarkss = 'Credit'; }
                    elseif ($newtotal >= 55)  { $gradess = 'C5'; $remarkss = 'Credit'; }
                    elseif ($newtotal >= 50)  { $gradess = 'C6'; $remarkss = 'Credit'; }
                    elseif ($newtotal >= 45)  { $gradess = 'D7'; $remarkss = 'Pass'; }
                    elseif ($newtotal >= 40)  { $gradess = 'E8'; $remarkss = 'Pass'; }
                    else                      { $gradess = 'F9'; $remarkss = 'Fail'; }
                }

                $data['grade']      = $gradess;
                $data['remark']     = $remarkss;
                $data['updated_at'] = now();

                // Item 5: Session archive
                $data['session'] = $currentSession;

                $oldTotal = $existing ? (float)$existing->total : null;

                if ($existing) {
                    DB::table('assessment')
                        ->where('studentid', $studentId)
                        ->where('subject', $subject)
                        ->update($data);
                } else {
                    $data['studentid']  = $studentId;
                    $data['subject']    = $subject;
                    $data['created_at'] = now();
                    $data['firstterm']  = $data['firstterm']  ?? 0;
                    $data['secondterm'] = $data['secondterm'] ?? 0;
                    $data['firsttest']  = $data['firsttest']  ?? 0;
                    $data['secondtest'] = $data['secondtest'] ?? 0;
                    $data['exam']       = $data['exam']       ?? 0;
                    $data['sbjposi']    = $data['sbjposi']    ?? 0;
                    $data['classave']   = $data['classave']   ?? 0;

                    DB::table('assessment')->insert($data);
                }

                // Item 15: Audit trail log
                DB::table('assessment_logs')->insert([
                    'user_id'    => auth()->id(),
                    'studentid'  => $studentId,
                    'subject'    => $subject,
                    'session'    => $currentSession,
                    'term'       => $term,
                    'old_total'  => $oldTotal,
                    'new_total'  => $newtotal,
                    'created_at' => now(),
                ]);
            }

            // Item 1/9/10: Auto-calculate subject positions and class averages
            // After all subjects saved, recompute sbjposi and classave for all students in the class
            $this->recalcSubjectPositions($studentId, $currentSession, $term);

            return back()->with('success', 'Assessment saved successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error saving assessment: ' . $e->getMessage());
        }
    }

    public function storeBulkAssessment(Request $request)
    {
        try {
            $isLocked = Setting::get('term_locked', '0') === '1';
            $isAdmin  = auth()->user()->status === 'Admin';
            if ($isLocked && !$isAdmin) {
                return back()->with('error', 'Results are currently locked by the Admin.');
            }

            $subjectName    = $request->subject_name;
            $currentSession = Setting::get('session', '2025/2026');
            $term           = Setting::get('term', '1ST');
            $studentIds     = $request->student_ids ?? [];
            $lastSavedId    = null;

            foreach ($studentIds as $index => $studentId) {
                $firsttest  = $request->firsttest[$index]  ?? null;
                $secondtest = $request->secondtest[$index] ?? null;
                $exam       = $request->exams[$index]      ?? null;

                // Skip rows where all score fields are blank
                if ($firsttest === '' && $secondtest === '' && $exam === '') continue;
                if ($firsttest === null && $secondtest === null && $exam === null) continue;

                $studentClass = DB::table('students')->where('id', $studentId)->value('clas') ?? '';
                $isJSS = str_starts_with(strtoupper($studentClass), 'JSS');

                $existing = DB::table('assessment')
                    ->where('studentid', $studentId)
                    ->where('subject', $subjectName)
                    ->first();

                $data = [];
                if ($firsttest !== null && $firsttest !== '') {
                    $val = (int)$firsttest;
                    if ($val > 20) { $this->errors[] = "CA1 > 20 for student $studentId — clamped."; $val = 20; }
                    $data['firsttest'] = max(0, $val);
                }
                if ($secondtest !== null && $secondtest !== '') {
                    $val = (int)$secondtest;
                    if ($val > 20) { $val = 20; }
                    $data['secondtest'] = max(0, $val);
                }
                if ($exam !== null && $exam !== '') {
                    $val = (int)$exam;
                    if ($val > 60) { $val = 60; }
                    $data['exam'] = max(0, $val);
                }

                if (empty($data)) continue;

                $ft = (int)($data['firsttest']  ?? ($existing->firsttest  ?? 0));
                $st = (int)($data['secondtest'] ?? ($existing->secondtest ?? 0));
                $ex = (int)($data['exam']       ?? ($existing->exam       ?? 0));
                $termTotal = $ft + $st + $ex;

                if ($term === '1ST') {
                    $data['firstterm'] = $termTotal;
                    $newtotal = $termTotal;
                } elseif ($term === '2ND') {
                    $data['secondterm'] = $termTotal;
                    $newtotal = $termTotal;
                } else {
                    $firstterm  = $existing->firstterm  ?? 0;
                    $secondterm = $existing->secondterm ?? 0;
                    $newtotal   = round(($firstterm + $secondterm + $termTotal) / 3, 2);
                }

                $data['total'] = $newtotal;

                if ($isJSS) {
                    if ($newtotal >= 70)     { $grade = 'A';  $remark = 'Excellent'; }
                    elseif ($newtotal >= 60) { $grade = 'B';  $remark = 'Very Good'; }
                    elseif ($newtotal >= 50) { $grade = 'C';  $remark = 'Good'; }
                    elseif ($newtotal >= 40) { $grade = 'P';  $remark = 'Pass'; }
                    else                     { $grade = 'F';  $remark = 'Fail'; }
                } else {
                    if ($newtotal >= 75)     { $grade = 'A1'; $remark = 'Excellent'; }
                    elseif ($newtotal >= 70) { $grade = 'B2'; $remark = 'Very Good'; }
                    elseif ($newtotal >= 65) { $grade = 'B3'; $remark = 'Good'; }
                    elseif ($newtotal >= 60) { $grade = 'C4'; $remark = 'Credit'; }
                    elseif ($newtotal >= 55) { $grade = 'C5'; $remark = 'Credit'; }
                    elseif ($newtotal >= 50) { $grade = 'C6'; $remark = 'Credit'; }
                    elseif ($newtotal >= 45) { $grade = 'D7'; $remark = 'Pass'; }
                    elseif ($newtotal >= 40) { $grade = 'E8'; $remark = 'Pass'; }
                    else                     { $grade = 'F9'; $remark = 'Fail'; }
                }

                $data['grade']      = $grade;
                $data['remark']     = $remark;
                $data['session']    = $currentSession;
                $data['updated_at'] = now();

                $oldTotal = $existing ? (float)$existing->total : null;

                if ($existing) {
                    DB::table('assessment')
                        ->where('studentid', $studentId)
                        ->where('subject', $subjectName)
                        ->update($data);
                } else {
                    $data['studentid']  = $studentId;
                    $data['subject']    = $subjectName;
                    $data['created_at'] = now();
                    $data['firstterm']  = $data['firstterm']  ?? 0;
                    $data['secondterm'] = $data['secondterm'] ?? 0;
                    $data['firsttest']  = $data['firsttest']  ?? 0;
                    $data['secondtest'] = $data['secondtest'] ?? 0;
                    $data['exam']       = $data['exam']       ?? 0;
                    $data['sbjposi']    = 0;
                    $data['classave']   = 0;
                    DB::table('assessment')->insert($data);
                }

                DB::table('assessment_logs')->insert([
                    'user_id'    => auth()->id(),
                    'studentid'  => $studentId,
                    'subject'    => $subjectName,
                    'session'    => $currentSession,
                    'term'       => $term,
                    'old_total'  => $oldTotal,
                    'new_total'  => $newtotal,
                    'created_at' => now(),
                ]);

                $lastSavedId = $studentId;
            }

            if ($lastSavedId) {
                $this->recalcSubjectPositions($lastSavedId, $currentSession, $term);
            }

            return back()->with('success', 'All scores saved successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error saving scores: ' . $e->getMessage());
        }
    }

    public function storeBulkPsycho(Request $request)
    {
        try {
            $studentIds  = $request->student_ids ?? [];
            $daysOpened  = $request->days_opened_global ? (int)$request->days_opened_global : null;
            $fields = ['punctuality','leadership','demeanor','honesty','friendliness',
                       'obedience','cooperation','selfcontrol','attentiveness','initiative',
                       'organisation','perseverance','fluency','sports','cultural',
                       'technical','labour','neatness'];

            foreach ($studentIds as $studentId) {
                $existing = DB::table('psychomotor')->where('studentid', $studentId)->first();
                $data = [];

                foreach ($fields as $f) {
                    $val = $request->input("{$f}.{$studentId}");
                    if ($val !== null && $val !== '') $data[$f] = (int)$val;
                }

                $att = $request->input("attendance.{$studentId}");
                if ($att !== null && $att !== '') $data['attendance'] = (int)$att;

                $comm = $request->input("classteacher_comment.{$studentId}");
                if ($comm !== null) $data['classteacher_comment'] = $comm;

                if ($daysOpened !== null) $data['days_opened'] = $daysOpened;

                if (empty($data)) continue;

                $data['updated_at'] = now();

                if ($existing) {
                    DB::table('psychomotor')->where('studentid', $studentId)->update($data);
                } else {
                    $data['studentid']  = $studentId;
                    $data['created_at'] = now();
                    DB::table('psychomotor')->insert($data);
                }
            }

            return back()->with('success', 'Psychomotor records saved for all students!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error saving records: ' . $e->getMessage());
        }
    }

    /**
     * Item 1/9/10: Recalculate subject positions and class averages for all
     * students in the same class as $studentId. Done in bulk to avoid N+1.
     */
    private function recalcSubjectPositions(int $studentId, string $session, string $term): void
    {
        // Get the student's class
        $studentClass = DB::table('students')->where('id', $studentId)->value('clas');
        if (!$studentClass) return;

        // Get all student IDs in this class
        $classStudentIds = DB::table('students')
            ->where('clas', $studentClass)
            ->pluck('id')
            ->toArray();

        if (empty($classStudentIds)) return;

        // Load all assessment rows for students in this class (bulk, no N+1)
        $allRows = DB::table('assessment')
            ->whereIn('studentid', $classStudentIds)
            ->get();

        // Group by subject
        $bySubject = [];
        foreach ($allRows as $row) {
            $bySubject[$row->subject][] = $row;
        }

        // For each subject, compute class average and rank every student
        foreach ($bySubject as $subject => $rows) {
            // Sort descending by total
            usort($rows, fn($a, $b) => $b->total <=> $a->total);

            $count   = count($rows);
            $sumTotal = array_sum(array_column($rows, 'total'));
            $classAvg = $count > 0 ? round($sumTotal / $count, 2) : 0;

            foreach ($rows as $position => $row) {
                DB::table('assessment')
                    ->where('id', $row->id)
                    ->update([
                        'sbjposi'  => $position + 1,
                        'classave' => $classAvg,
                    ]);
            }
        }
    }
}
