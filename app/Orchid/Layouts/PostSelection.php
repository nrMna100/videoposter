<?php

namespace App\Orchid\Layouts;

use App\Orchid\Filters\PostFilter;
use App\Orchid\Filters\PostTemplateFilter;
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
            PostFilter::class,
            PostTemplateFilter::class,
        ];
    }
}
