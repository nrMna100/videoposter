<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Filters\Filterable;

class Post extends Model
{
    use Filterable, HasFactory;

    protected $fillable = [
        'name',
        'template_id',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);

    }
}
