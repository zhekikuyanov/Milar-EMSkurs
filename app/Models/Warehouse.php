<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Warehouse extends Model
{
    protected $table = 'warehouses';

    protected $fillable = ['code', 'name', 'type', 'address', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function equipment(): HasMany
    {
        return $this->hasMany(Equipment::class);
    }

    public function balances(): HasMany
    {
        return $this->hasMany(WarehouseBalance::class);
    }

    public function movementsFrom(): HasMany
    {
        return $this->hasMany(MaterialsMovement::class, 'warehouse_id');
    }

    public function movementsTo(): HasMany
    {
        return $this->hasMany(MaterialsMovement::class, 'to_warehouse_id');
    }
}
