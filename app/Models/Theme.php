<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

class Theme extends Model
{
    use AsSource, Attachable, Filterable;

    protected $fillable = [
        'name',
        'is_active',
        'template',
        'title_color',
        'description_color',
        'departure_background',
        'departure_color',
        'destination_background',
        'destination_color',
        'date_background',
        'date_color',
        'price_background',
        'price_color',
        'background_type',
        'departure_background_transparency',
        'destination_background_transparency',
        'date_background_transparency',
        'price_background_transparency',
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
