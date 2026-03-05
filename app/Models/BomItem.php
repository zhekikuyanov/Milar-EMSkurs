<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BomItem extends Model
{
    protected $table = 'bom_items';

    protected $fillable = ['bom_id', 'nomenclature_id', 'quantity', 'unit', 'sequence'];

    public function bom(): BelongsTo
    {
        return $this->belongsTo(Bom::class);
    }

    public function nomenclature(): BelongsTo
    {
        return $this->belongsTo(Nomenclature::class);
    }
}
