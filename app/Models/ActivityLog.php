<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'event_type',
        'description',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $eventType, string $description, array $metadata = []): self
    {
        return static::create([
            'user_id' => Auth::id(),
            'event_type' => $eventType,
            'description' => $description,
            'metadata' => $metadata ?: null,
        ]);
    }
}
