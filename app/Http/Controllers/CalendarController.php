<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CalendarEvent;
use App\Models\Setting;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $session        = Setting::get('session', '2025/2026');
        $filterSession  = $request->get('session', $session);

        $allSessions = CalendarEvent::distinct()->pluck('session')->sortDesc()->values();
        if ($allSessions->isEmpty()) $allSessions = collect([$session]);

        $events = CalendarEvent::where('session', $filterSession)
            ->orderBy('start_date')->get();

        return view('dashboard.calendar.index', compact('events', 'session', 'filterSession', 'allSessions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'      => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
            'type'       => 'required|in:holiday,exam,event,term_start,term_end',
            'session'    => 'required|string',
            'term'       => 'nullable|in:1ST,2ND,3RD',
        ]);

        CalendarEvent::create([
            'title'       => $request->title,
            'description' => $request->description,
            'start_date'  => $request->start_date,
            'end_date'    => $request->end_date,
            'type'        => $request->type,
            'session'     => $request->session,
            'term'        => $request->term,
            'created_by'  => auth()->id(),
        ]);

        return back()->with('success', 'Event added successfully.');
    }

    public function destroy($id)
    {
        CalendarEvent::findOrFail($id)->delete();
        return back()->with('success', 'Event deleted.');
    }
}
