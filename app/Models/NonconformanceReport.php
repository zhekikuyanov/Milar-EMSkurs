<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NonconformanceReport extends Model
{
    protected $table = 'nonconformance_reports';

    protected $fillable = [
        'number', 'defect_id', 'nomenclature_id', 'batch_number',
        'production_order_id', 'operations_execution_id', 'quantity', 'decision', 'created_by', 'comment'
    ];

    protected function casts(): array
    {
        return ['quantity' => 'decimal:4'];
    }

    public function defect(): BelongsTo
    {
        return $this->belongsTo(Defect::class);
    }

    public function nomenclature(): BelongsTo
    {
        return $this->belongsTo(Nomenclature::class);
    }

    public function productionOrder(): BelongsTo
    {
        return $this->belongsTo(ProductionOrder::class);
    }

    public function operationsExecution(): BelongsTo
    {
        return $this->belongsTo(OperationsExecution::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
