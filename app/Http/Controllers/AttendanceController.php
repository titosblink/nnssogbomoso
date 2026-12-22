<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Classes;
use App\Models\Students;
use App\Models\Setting;
use DB;

class AttendanceController extends Controller
{
    public function index()
    {
        $classes = Classes::orderBy('name')->get();
        $session = Setting::get('session', '2025/2026');
        $term    = Setting::get('term', '1ST');
        return view('dashboard.attendance.index', compact('classes', 'session', 'term'));
    }

    public function mark(Request $request)
    {
        $classes = Classes::orderBy('name')->get();
        $session = Setting::get('session', '2025/2026');
        $term    = Setting::get('term', '1ST');

        $selectedClass = $request->get('class_name', $classes->first()?->name);
        $date          = $request->get('date', today()->toDateString());

        $students = Students::where('clas', $selectedClass)->orderBy('surname')->get();

        $existing = Attendance::where('class_name', $selectedClass)
            ->where('date', $date)
            ->get()->keyBy('student_id');

        return view('dashboard.attendance.mark', compact(
            'classes', 'session', 'term', 'selectedClass', 'date', 'students', 'existing'
        ));
    }

    public function save(Request $request)
    {
        $request->validate([
            'class_name' => 'required|string',
            'date'       => 'required|date',
        ]);

        $session  = Setting::get('session', '2025/2026');
        $term     = Setting::get('term', '1ST');
        $statuses = $request->input('status', []);

        $students = Students::where('clas', $request->class_name)->pluck('id');

        foreach ($students as $sid) {
            $status = $statuses[$sid] ?? 'absent';
            Attendance::updateOrCreate(
                ['student_id' => $sid, 'date' => $request->date],
                [
                    'class_name' => $request->class_name,
                    'status'     => $status,
                    'session'    => $session,
                    'term'       => $term,
                    'marked_by'  => auth()->id(),
                ]
            );
        }

        return back()->with('success', 'Attendance saved for ' . $request->date);
    }

    public function report(Request $request)
    {
        $classes        = Classes::orderBy('name')->get();
        $session        = Setting::get('session', '2025/2026');
        $term           = Setting::get('term', '1ST');
        $selectedClass  = $request->get('class_name', $classes->first()?->name);
        $filterMonth    = $request->get('month', now()->format('Y-m'));

        $students = Students::where('clas', $selectedClass)->orderBy('surname')->get();

        // Dates for the selected month
        $start = \Carbon\Carbon::parse($filterMonth . '-01');
        $end   = $start->copy()->endOfMonth();
        $dates = [];
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            $dates[] = $d->toDateString();
        }

        $records = Attendance::where('class_name', $selectedClass)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()->groupBy('student_id');

        // Build summary per student
        $summary = $students->map(function ($stu) use ($records, $dates) {
            $recs     = $records->get($stu->id, collect());
            $present  = $recs->where('status', 'present')->count();
            $absent   = $recs->where('status', 'absent')->count();
            $late     = $recs->where('status', 'late')->count();
            $byDate   = $recs->keyBy('date');
            return compact('stu', 'present', 'absent', 'late', 'byDate');
        });

        return view('dashboard.attendance.report', compact(
            'classes', 'selectedClass', 'session', 'term',
            'summary', 'dates', 'filterMonth', 'students'
        ));
    }
}
