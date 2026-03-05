<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Defect extends Model
{
    protected $fillable = ['code', 'name', 'category', 'description', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function nonconformanceReports(): HasMany
    {
        return $this->hasMany(NonconformanceReport::class, 'defect_id');
    }
}
