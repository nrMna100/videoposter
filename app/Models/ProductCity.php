<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;

class ProductCity extends Model
{
    use AsSource, Attachable, Filterable, Sortable;

    protected $fillable = [
        'product_id',
        'name_ru',
        'name_kz',
        'night_count',
        'date',
        'cost',
    ];
}
