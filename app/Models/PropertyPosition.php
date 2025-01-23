<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyPosition extends Model
{
    use HasFactory;

    protected $fillable = [
        'x',
        'y',
        'z',
        'property_id'
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
