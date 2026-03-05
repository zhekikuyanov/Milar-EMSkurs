<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipment extends Model
{
    protected $fillable = ['code', 'name', 'model', 'status', 'warehouse_id', 'description'];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function routeOperations(): HasMany
    {
        return $this->hasMany(RouteOperation::class, 'equipment_id');
    }

    public function downtimes(): HasMany
    {
        return $this->hasMany(EquipmentDowntime::class, 'equipment_id');
    }
}
