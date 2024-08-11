<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

class Country extends Model
{
    use AsSource, Filterable;

    protected $fillable = [
        'name_ru',
        'name_kz'
    ];
}
