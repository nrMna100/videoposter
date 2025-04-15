<?php

	namespace App\Orchid\Filters;

	use App\Models\Role;
    use App\Models\Template;
    use Illuminate\Database\Eloquent\Builder;
    use Orchid\Filters\Filter;
    use Orchid\Screen\Field;
    use Orchid\Screen\Fields\Select;

    class PostTemplateFilter extends Filter
	{
        /**
         * The displayable name of the filter.
         *
         * @return string
         */
        public function name(): string
        {
            return 'Шаблон';
        }

        /**
         * The array of matched parameters.
         *
         * @return array|null
         */
        public function parameters(): ?array
        {
            return ['template'];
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
            return $builder->where('template_id', $this->request->get('template'));
        }

        /**
         * Get the display fields.
         *
         * @return Field[]
         */
        public function display(): iterable
        {
            return [
                Select::make('template')
                    ->options($this->getAvailableTemplates())
                    ->title('Шаблон')
                    ->value($this->request->get('template')),
            ];
        }

        /**
         * Value to be displayed
         */
        public function value(): string
        {
            return $this->name().': '. Template::find($this->request->get('template'))->name;
        }

        public function getAvailableTemplates(): array
        {
            $template_ids = [];
            foreach (auth()->user()->getRoles() as $role) {
                $templates_arr = Role::find($role->id)
                    ->templates()
                    ->pluck('template_id')
                    ->toArray();

                if (sizeof($templates_arr) > 0) {
                    $template_ids = array_merge($template_ids, $templates_arr);
                }
            }

            $templates = $template_ids
                ? Template::whereIn('id', $template_ids)->select('id', 'name')->get()
                : [];
            $tmps = [];
            foreach ($templates as $template) {
                $tmps[$template->id] = $template->name;
            }

            return $tmps;
        }
	}
