<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyColor extends Model
{
    use HasFactory;

    protected $fillable = [
        'bg_color',
        'text_color',
        'border_color',
        'property_id'
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
