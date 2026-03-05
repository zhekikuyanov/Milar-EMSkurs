<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RouteOperation extends Model
{
    protected $fillable = ['technology_route_id', 'sequence', 'name', 'equipment_id', 'norm_time_minutes', 'description'];

    public function technologyRoute(): BelongsTo
    {
        return $this->belongsTo(TechnologyRoute::class);
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function executions(): HasMany
    {
        return $this->hasMany(OperationsExecution::class, 'route_operation_id');
    }
}
