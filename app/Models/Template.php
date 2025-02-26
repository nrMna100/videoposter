<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

class Template extends Model
{
    use Attachable, AsSource, Filterable, HasFactory;

    protected $fillable = [
        'name',
        'width',
        'height',
    ];

    public function posts(): hasMany
    {
        return $this->hasMany(Post::class);
    }

    public function media(): hasMany
    {
        return $this->hasMany(Media::class);
    }

    public function properties(): hasMany
    {
        return $this->hasMany(Property::class);
    }
}
