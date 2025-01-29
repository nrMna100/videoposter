<?php

namespace App\Orchid\Layouts;

use App\Orchid\Filters\TemplateFilter;
use Orchid\Filters\Filter;
use Orchid\Screen\Layouts\Selection;

class TemplateSelection extends Selection
{
    /**
     * @return Filter[]
     */
    public function filters(): iterable
    {
        return [
            TemplateFilter::class
        ];
    }
}
