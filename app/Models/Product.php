<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

class Product extends Model
{
    use AsSource, Attachable, Filterable;

    protected $fillable = [
        'country_id',
        'theme_id',
        'description',
        'city_ru',
        'city_kz',
    ];

    public function country():BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function theme():HasOne
    {
        return $this->HasOne(Theme::class, 'theme_id');
    }
}
