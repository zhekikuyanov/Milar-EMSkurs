<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OperationsExecution extends Model
{
    protected $table = 'operations_execution';

    protected $fillable = [
        'production_order_id', 'route_operation_id', 'equipment_id', 'operator_id',
        'started_at', 'finished_at', 'quantity_good', 'quantity_defect', 'parameters', 'status'
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
            'quantity_good' => 'decimal:4',
            'quantity_defect' => 'decimal:4',
            'parameters' => 'array',
        ];
    }

    public function productionOrder(): BelongsTo
    {
        return $this->belongsTo(ProductionOrder::class);
    }

    public function routeOperation(): BelongsTo
    {
        return $this->belongsTo(RouteOperation::class);
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function qualityControls(): HasMany
    {
        return $this->hasMany(QualityControl::class, 'operations_execution_id');
    }

    public function nonconformanceReports(): HasMany
    {
        return $this->hasMany(NonconformanceReport::class, 'operations_execution_id');
    }
}
