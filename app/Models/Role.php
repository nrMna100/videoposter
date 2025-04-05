<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Orchid\Platform\Models\Role as OrchidRole;

class Role extends OrchidRole
{
    public function templates(): BelongsToMany
    {
        return $this->belongsToMany(Template::class, 'role_templates');
    }
}
