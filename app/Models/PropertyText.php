<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Orchid\Screen\AsSource;

class PropertyText extends Model
{
    use AsSource;

    protected $fillable = [
        'property_id',
        'post_id',
        'text',
    ];
}
