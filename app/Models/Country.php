<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

class Country extends Model
{
    use AsSource, Attachable, Filterable;

    protected $fillable = [
        'name_ru',
        'name_kz'
    ];
}
