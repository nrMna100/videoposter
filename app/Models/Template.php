<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Template extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function posts(): hasMany
    {
        return $this->hasMany(Post::class);
    }

    public function properties(): hasMany
    {
        return $this->hasMany(Property::class);
    }
}
