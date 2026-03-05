<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Nomenclature extends Model
{
    protected $table = 'nomenclature';

    protected $fillable = ['code', 'name', 'type', 'unit', 'description', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function boms(): HasMany
    {
        return $this->hasMany(Bom::class);
    }

    public function technologyRoutes(): HasMany
    {
        return $this->hasMany(TechnologyRoute::class);
    }

    public function productionOrders(): HasMany
    {
        return $this->hasMany(ProductionOrder::class);
    }

    public function bomItems(): HasMany
    {
        return $this->hasMany(BomItem::class);
    }

    public function warehouseBalances(): HasMany
    {
        return $this->hasMany(WarehouseBalance::class);
    }
}
