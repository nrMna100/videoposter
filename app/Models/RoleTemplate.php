<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Orchid\Screen\AsSource;

class RoleTemplate extends Model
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
