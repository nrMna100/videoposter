<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

class Post extends Model
{
    use AsSource, Filterable;

    protected $fillable = [
        'name',
        'template_id',
        'media_id',
        'media_x1',
        'media_x2',
        'media_y1',
        'media_y2',
        'media_gravity',
        'is_new',
        'render_path',
        'render_type'
    ];

    public function delete() {
        $disk = Storage::disk('public');

        if ($this->render_path !== null && $disk->exists($this->render_path)) {
            return $disk->deleteDirectory("/post/{$this->id}/");
        }

        return parent::delete();
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }

    public function renderUrl():?string
    {
        $disk = Storage::disk('public');

        if ($this->render_path !== null && $disk->exists($this->render_path)) {
            return $disk->url($this->render_path);
        }

        return null;
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }
}
