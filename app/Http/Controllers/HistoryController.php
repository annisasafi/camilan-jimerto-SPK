<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\CalculationRun;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    private const EVENT_GROUPS = [
        'imports' => ['csv_import'],
        'calculations' => ['calculation_run_created', 'calculation_run_activated', 'calculation_run_deleted', 'ahp_updated', 'assessment_updated', 'simulation_saved', 'simulation_applied'],
        'changes' => ['sales_recap_saved', 'product_updated', 'criterion_updated'],
    ];

    public function index(Request $request)
    {
        $validated = $request->validate([
            'type' => 'nullable|in:all,imports,calculations,changes',
        ]);
        $type = $validated['type'] ?? 'all';

        $query = ActivityLog::with('user')->latest();
        if ($type !== 'all') {
            $query->whereIn('event_type', self::EVENT_GROUPS[$type]);
        }

        $activities = $query->paginate(20)->withQueryString();
        $runs = CalculationRun::with('user')->latest('id')->limit(10)->get();

        return view('history.index', compact('activities', 'runs', 'type'));
    }
}
