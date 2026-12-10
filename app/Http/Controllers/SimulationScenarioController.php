<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\CalculationRun;
use App\Models\Criterion;
use App\Models\SimulationScenario;
use App\Services\AhpService;
use App\Services\SawService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SimulationScenarioController extends Controller
{
    public function __construct(
        protected AhpService $ahpService,
        protected SawService $sawService
    ) {}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'run_id' => 'required|exists:calculation_runs,id',
            'title' => 'required|string|max:120',
            'weights' => 'required|array',
            'weights.*' => 'required|numeric|min:0|max:100',
        ]);

        $criteria = Criterion::orderBy('id')->get();
        $providedWeights = $validated['weights'];
        $weightIds = array_map('intval', array_keys($providedWeights));
        $expectedIds = $criteria->pluck('id')->map(fn($id) => (int) $id)->all();
        sort($weightIds);
        sort($expectedIds);

        if ($weightIds !== $expectedIds) {
            throw ValidationException::withMessages([
                'weights' => 'Bobot simulasi harus memuat tepat satu nilai untuk setiap kriteria.',
            ]);
        }

        $weightTotal = array_sum($providedWeights);
        if ($weightTotal <= 0) {
            throw ValidationException::withMessages([
                'weights' => 'Total bobot simulasi harus lebih besar dari nol.',
            ]);
        }

        $weights = [];
        foreach ($criteria as $criterion) {
            $weights[$criterion->id] = (float) $providedWeights[$criterion->id] / $weightTotal;
        }

        $run = CalculationRun::findOrFail($validated['run_id']);
        $rankings = $this->sawService->calculate($run, $weights)['rankings'];
        $scenario = SimulationScenario::create([
            'calculation_run_id' => $run->id,
            'user_id' => Auth::id(),
            'run_title' => $run->title,
            'title' => $validated['title'],
            'weights' => $weights,
            'top_rankings' => collect($rankings)->take(10)->map(fn(array $ranking) => [
                'product_name' => $ranking['product_name'],
                'rank' => $ranking['rank'],
                'final_score' => $ranking['final_score'],
                'priority_tier' => $ranking['priority_tier'],
            ])->values()->all(),
        ]);

        ActivityLog::record('simulation_saved', "Skenario simulasi '{$scenario->title}' disimpan.", [
            'run_id' => $run->id,
            'scenario_id' => $scenario->id,
        ]);

        return back()->with('success', "Skenario '{$scenario->title}' berhasil disimpan.");
    }

    public function apply(int $id)
    {
        $scenario = SimulationScenario::findOrFail($id);
        $run = $scenario->run;
        abort_if(!$run, 404, 'Periode asal skenario sudah tidak tersedia.');

        $criteria = Criterion::orderBy('id')->get();
        $pairwiseValues = [];

        for ($i = 0; $i < $criteria->count(); $i++) {
            for ($j = $i + 1; $j < $criteria->count(); $j++) {
                $criterion1 = $criteria[$i];
                $criterion2 = $criteria[$j];
                $weight1 = (float) ($scenario->weights[$criterion1->id] ?? 0);
                $weight2 = (float) ($scenario->weights[$criterion2->id] ?? 0);

                if ($weight1 <= 0 || $weight2 <= 0) {
                    return back()->with('error', 'Skenario dengan bobot nol tidak dapat diterapkan ke matriks AHP. Naikkan semua bobot di atas nol, lalu simpan ulang skenario.');
                }

                $ratio = $weight1 / $weight2;
                $scale = max(1, min(9, (int) round(max($ratio, 1 / $ratio))));
                $pairwiseValues["{$criterion1->id}_{$criterion2->id}"] = $ratio >= 1 ? $scale : 1 / $scale;
            }
        }

        $result = $this->ahpService->saveCalculation($run, $pairwiseValues, $criteria);
        $this->sawService->calculateAndSave($run);
        ActivityLog::record('simulation_applied', "Skenario '{$scenario->title}' diterapkan ke bobot AHP.", [
            'run_id' => $run->id,
            'scenario_id' => $scenario->id,
            'consistency_ratio' => $result['consistency_ratio'],
            'is_consistent' => $result['is_consistent'],
        ]);

        $message = "Skenario diterapkan ke matriks AHP dengan skala Saaty terdekat. Bobot dihitung ulang; CR = "
            . number_format($result['consistency_ratio'], 4) . '.';

        return redirect()->route('ahp.index', ['run_id' => $run->id])
            ->with($result['is_consistent'] ? 'success' : 'warning', $message);
    }
}
