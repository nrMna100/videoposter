<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

class MediaTag extends Model
{
    use AsSource;

    /**
     * @var array
     */
    protected $fillable = [
        'media',
        'tag',
    ];
}
