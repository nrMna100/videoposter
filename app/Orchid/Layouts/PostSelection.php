<?php

namespace App\Orchid\Layouts;

use App\Orchid\Filters\PostFilter;
use Orchid\Filters\Filter;
use Orchid\Screen\Layouts\Selection;

class PostSelection extends Selection
{
    /**
     * @return Filter[]
     */
    public function filters(): iterable
    {
        return [
            PostFilter::class
        ];
    }
}
