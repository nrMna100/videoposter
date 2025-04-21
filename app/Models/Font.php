<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Orchid\Attachment\Attachable;
use Orchid\Screen\AsSource;

class Font extends Model
{
    use AsSource, Attachable;

    protected $fillable = [
        'name'
    ];
}
