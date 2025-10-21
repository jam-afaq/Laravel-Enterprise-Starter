<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    /**
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $query = Activity::with(['subject', 'causer'])->latest();

        // Filter by event type
        if ($request->has('event') && $request->event !== 'all') {
            $query->where('event', $request->event);
        }

        // Filter by date
        if ($request->has('date') && $request->date) {
            $query->whereDate('created_at', $request->date);
        }

        // Search by description
        if ($request->has('search') && $request->search) {
            $query->where('description', 'like', '%' . $request->search . '%');
        }

        $activities = $query->paginate(20);

        // Get event types for filter
        $eventTypes = Activity::select('event')
            ->distinct()
            ->pluck('event')
            ->filter();

        return view('activity-logs.index', compact('activities', 'eventTypes'));
    }
}
