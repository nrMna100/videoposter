<?php

	namespace App\Orchid\Layouts\Media;

    use App\Orchid\Filters\MediaTagFilter;
    use Orchid\Filters\Filter;
    use Orchid\Screen\Layouts\Selection;

    class MediaFiltersSelection extends Selection
	{
        /**
         * @return Filter[]
         */
        public function filters(): iterable
        {
            return [
                MediaTagFilter::class
            ];
        }
	}
