<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'order',
        'type',
        'template_id',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function position(): HasOne
    {
        return $this->hasOne(PropertyPosition::class);
    }

    public function color(): HasOne
    {
        return $this->hasOne(PropertyColor::class);
    }

    public function data(): HasMany
    {
        return $this->hasMany(PropertyData::class);
    }
}
