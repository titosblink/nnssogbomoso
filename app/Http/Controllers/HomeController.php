<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Setting;
use App\Models\Classes;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     * Item 8: Dashboard with live statistics
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // Live statistics
        $totalStudents       = DB::table('students')->count();
        $totalTeachers       = DB::table('users')->where('status', 'Teachers')->count();
        $totalClasses        = DB::table('classes')->count();
        $studentsWithResults = DB::table('assessment')->distinct()->count('studentid');
        $pendingStudents     = max(0, $totalStudents - $studentsWithResults);
        $currentSession      = Setting::get('session', '2025/2026');
        $currentTerm         = Setting::get('term', '1ST');
        $termLocked          = Setting::get('term_locked', '0') === '1';

        // Per-class breakdown (2 queries, no N+1)
        $countByClass = DB::table('students')
            ->select('clas', DB::raw('count(*) as student_count'))
            ->groupBy('clas')->pluck('student_count', 'clas');

        $resultsCountByClass = DB::table('assessment')
            ->join('students', 'assessment.studentid', '=', 'students.id')
            ->select('students.clas', DB::raw('count(distinct assessment.studentid) as with_results'))
            ->groupBy('students.clas')->pluck('with_results', 'clas');

        $classBreakdown = Classes::orderBy('name')->get()->map(function ($c) use ($countByClass, $resultsCountByClass) {
            $c->student_count = $countByClass->get($c->name, 0);
            $c->with_results  = $resultsCountByClass->get($c->name, 0);
            $c->pending       = max(0, $c->student_count - $c->with_results);
            return $c;
        });

        // Feature 8: Dashboard chart data — class averages bar chart
        $chartData = Classes::orderBy('name')->get()->map(function ($cls) use ($currentSession) {
            $avg = DB::table('assessment')
                ->join('students', 'assessment.studentid', '=', 'students.id')
                ->where('students.clas', $cls->name)
                ->where(function ($q) use ($currentSession) {
                    $q->where('assessment.session', $currentSession)->orWhereNull('assessment.session');
                })->avg('assessment.total');
            return ['class' => $cls->name, 'avg' => round($avg ?? 0, 1)];
        })->filter(fn($c) => $c['avg'] > 0)->values();

        // Feature 7: Upcoming calendar events (next 30 days)
        $upcomingEvents = DB::table('calendar_events')
            ->where('start_date', '>=', now()->toDateString())
            ->where('start_date', '<=', now()->addDays(30)->toDateString())
            ->orderBy('start_date')->limit(5)->get();

        return view('dashboard.home', compact(
            'totalStudents', 'totalTeachers', 'totalClasses',
            'studentsWithResults', 'pendingStudents',
            'currentSession', 'currentTerm', 'termLocked', 'classBreakdown',
            'chartData', 'upcomingEvents'
        ));
    }
}
