<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SimulationScenario extends Model
{
    protected $fillable = [
        'calculation_run_id',
        'user_id',
        'run_title',
        'title',
        'weights',
        'top_rankings',
    ];

    protected $casts = [
        'weights' => 'array',
        'top_rankings' => 'array',
    ];

    public function run(): BelongsTo
    {
        return $this->belongsTo(CalculationRun::class, 'calculation_run_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
