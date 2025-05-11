<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Platform\Models\Role;
use Orchid\Screen\AsSource;

class Template extends Model
{
    use Attachable, AsSource, Filterable, HasFactory;

    protected $fillable = [
        'name',
        'width',
        'height',
        'notification_channel_id',
        'media_x1',
        'media_x2',
        'media_y1',
        'media_y2',
        'media_gravity',
        'media_index',
        'kilo_bitrate'
    ];

    public function delete(): ?bool
    {
        $this->attachments()->delete();
        $this->properties()->delete();
        $this->posts()->delete();

        return parent::delete();
    }

    public function posts(): hasMany
    {
        return $this->hasMany(Post::class);
    }

    public function notificationChannel(): BelongsTo
    {
        return $this->belongsTo(NotificationChannel::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_templates');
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
