<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Screen\AsSource;

class PropertyPosition extends Model
{
    use AsSource;

    protected $fillable = [
        'property_id',
        'x1',
        'x2',
        'y1',
        'y2',
        'gravity',
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
