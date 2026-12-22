<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FeePayment;
use App\Models\Classes;
use App\Models\Students;
use App\Models\Setting;
use DB;

class FeeController extends Controller
{
    public function index(Request $request)
    {
        $classes        = Classes::orderBy('name')->get();
        $session        = Setting::get('session', '2025/2026');
        $term           = Setting::get('term', '1ST');
        $selectedClass  = $request->get('class_name', '');
        $filterSession  = $request->get('session', $session);
        $filterTerm     = $request->get('term', $term);

        $students = collect();
        $payments = collect();
        $summary  = [];

        if ($selectedClass) {
            $students = Students::where('clas', $selectedClass)->orderBy('surname')->get();

            $payments = FeePayment::where('class_name', $selectedClass)
                ->where('session', $filterSession)
                ->where('term', $filterTerm)
                ->get()->keyBy('student_id');

            $paidCount   = $payments->count();
            $unpaidCount = $students->count() - $paidCount;
            $totalAmount = $payments->sum('amount');

            $summary = compact('paidCount', 'unpaidCount', 'totalAmount');
        }

        $allSessions = FeePayment::distinct()->pluck('session')->sortDesc()->values();

        return view('dashboard.fees.index', compact(
            'classes', 'session', 'term', 'selectedClass',
            'filterSession', 'filterTerm', 'students', 'payments', 'summary', 'allSessions'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'     => 'required|integer',
            'class_name'     => 'required|string',
            'session'        => 'required|string',
            'term'           => 'required|in:1ST,2ND,3RD',
            'amount'         => 'required|numeric|min:0',
            'payment_method' => 'nullable|string|max:50',
            'reference'      => 'nullable|string|max:100',
            'notes'          => 'nullable|string',
        ]);

        $existing = FeePayment::where('student_id', $request->student_id)
            ->where('session', $request->session)
            ->where('term', $request->term)
            ->first();

        if ($existing) {
            $existing->update([
                'amount'         => $request->amount,
                'payment_method' => $request->payment_method,
                'reference'      => $request->reference,
                'notes'          => $request->notes,
                'recorded_by'    => auth()->id(),
            ]);
        } else {
            FeePayment::create([
                'student_id'     => $request->student_id,
                'class_name'     => $request->class_name,
                'session'        => $request->session,
                'term'           => $request->term,
                'amount'         => $request->amount,
                'payment_method' => $request->payment_method,
                'reference'      => $request->reference,
                'notes'          => $request->notes,
                'recorded_by'    => auth()->id(),
            ]);
        }

        return back()->with('success', 'Payment recorded successfully.');
    }

    public function bulkMark(Request $request)
    {
        $request->validate([
            'class_name' => 'required|string',
            'session'    => 'required|string',
            'term'       => 'required|in:1ST,2ND,3RD',
            'amount'     => 'required|numeric|min:0',
        ]);

        $students = Students::where('clas', $request->class_name)->pluck('id');
        $markedIds = $request->input('student_ids', []);

        foreach ($markedIds as $sid) {
            FeePayment::updateOrCreate(
                ['student_id' => $sid, 'session' => $request->session, 'term' => $request->term],
                [
                    'class_name'     => $request->class_name,
                    'amount'         => $request->amount,
                    'payment_method' => $request->payment_method ?? 'Cash',
                    'reference'      => $request->reference,
                    'recorded_by'    => auth()->id(),
                ]
            );
        }

        return back()->with('success', count($markedIds) . ' payment(s) recorded.');
    }

    public function destroy($id)
    {
        FeePayment::findOrFail($id)->delete();
        return back()->with('success', 'Payment record removed.');
    }
}
