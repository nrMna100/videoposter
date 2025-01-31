<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Orchid\Filters\Filterable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;

class Property extends Model
{
    use AsSource, Sortable;

    protected $fillable = [
        'name',
        'order',
        'type',
        'template_id'
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(PropertyType::class, 'property_type_id');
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
