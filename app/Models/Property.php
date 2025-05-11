<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Orchid\Attachment\Attachable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;

class Property extends Model
{
    use AsSource, Attachable, HasFactory, Sortable;

    protected $fillable = [
        'name',
        'order',
        'type',
        'template_id',
        'font_id'
    ];


    /**
     * @return bool|null
     */
    public function delete(): ?bool
    {
        $this->attachments()->delete();
        $this->position()->delete();
        $this->color()->delete();
        $this->data()->delete();
        $this->text()->delete();

        return parent::delete();
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function position(): HasOne
    {
        return $this->hasOne(PropertyPosition::class);
    }

    public function color(): HasOne
    {
        return $this->hasOne(PropertyColor::class);
    }

    public function font(): BelongsTo
    {
        return $this->belongsTo(Font::class);
    }

    public function data(): HasOne
    {
        return $this->hasOne(PropertyData::class);
    }

    public function text(): HasMany
    {
        return $this->hasMany(PropertyText::class);
    }
}
