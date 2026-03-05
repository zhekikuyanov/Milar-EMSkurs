<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QualityControl extends Model
{
    protected $table = 'quality_control';

    protected $fillable = [
        'type', 'nomenclature_id', 'batch_number', 'production_order_id', 'operations_execution_id',
        'inspector_id', 'inspected_at', 'result', 'quantity_checked', 'quantity_rejected', 'comment'
    ];

    protected function casts(): array
    {
        return [
            'inspected_at' => 'datetime',
            'quantity_checked' => 'decimal:4',
            'quantity_rejected' => 'decimal:4',
        ];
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

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }
}
