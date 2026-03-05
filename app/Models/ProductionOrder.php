<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductionOrder extends Model
{
    protected $fillable = [
        'number', 'nomenclature_id', 'quantity', 'technology_route_id',
        'status', 'planned_start', 'planned_end', 'started_at', 'completed_at', 'notes', 'created_by'
    ];

    protected function casts(): array
    {
        return [
            'planned_start' => 'date',
            'planned_end' => 'date',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'quantity' => 'decimal:4',
        ];
    }

    public function nomenclature(): BelongsTo
    {
        return $this->belongsTo(Nomenclature::class);
    }

    public function technologyRoute(): BelongsTo
    {
        return $this->belongsTo(TechnologyRoute::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function executions(): HasMany
    {
        return $this->hasMany(OperationsExecution::class);
    }

    public function materialsMovements(): HasMany
    {
        return $this->hasMany(MaterialsMovement::class);
    }
}
