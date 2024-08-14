<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

class NotificationChannel extends Model
{
    use AsSource, Filterable;

    protected $fillable = [
        'is_available',
        'name',
        'processor',
        'contact'
    ];

    protected $casts = [
        'is_available' => 'boolean'
    ];
}
