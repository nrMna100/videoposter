<?php

	namespace App\Orchid\Filters;

    use App\Models\Tag;
    use Illuminate\Contracts\Container\BindingResolutionException;
    use Illuminate\Database\Eloquent\Builder;
    use Orchid\Filters\Filter;
    use Orchid\Screen\Field;
    use Orchid\Screen\Fields\Relation;

    class MediaTagFilter extends Filter
	{
        /**
         * The displayable name of the filter.
         *
         * @return string
         */
        public function name(): string
        {
            return 'Тег';
        }

        /**
         * The array of matched parameters.
         *
         * @return array|null
         */
        public function parameters(): ?array
        {
            return ['tag'];
        }

        /**
         * Apply to a given Eloquent query builder.
         *
         * @param Builder $builder
         *
         * @return Builder
         */
        public function run(Builder $builder): Builder
        {
            return $builder->with('tags')->whereHas('tags', function (Builder $builder) {
               $builder->where('tag_id', $this->request->get('tag'));
            });
        }

        /**
         * Get the display fields.
         *
         * @return Field[]
         */
        public function display(): iterable
        {
            return [
                Relation::make('tag')
                    ->fromModel(Tag::class, 'name', 'id')
                    ->chunk(10)
                    ->title($this->name())
                    ->value($this->request->get('tag'))
            ];
        }

        /**
         * Value to be displayed
         */
        public function value(): string
        {
            return $this->name().': '.Tag::find($this->request->get('tag'))->name;
        }
	}
