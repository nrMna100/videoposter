<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyColor extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'bg_color',
        'bg_transparency',
        'border_color',
        'border_transparency',
        'font_color',
        'font_transparency',
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
