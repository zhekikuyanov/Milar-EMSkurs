<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialsMovement extends Model
{
    protected $table = 'materials_movement';

    protected $fillable = [
        'type', 'warehouse_id', 'nomenclature_id', 'batch_number', 'quantity',
        'to_warehouse_id', 'production_order_id', 'user_id', 'document_ref', 'comment'
    ];

    protected function casts(): array
    {
        return ['quantity' => 'decimal:4'];
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function nomenclature(): BelongsTo
    {
        return $this->belongsTo(Nomenclature::class);
    }

    public function toWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'to_warehouse_id');
    }

    public function productionOrder(): BelongsTo
    {
        return $this->belongsTo(ProductionOrder::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
