<?php

namespace App\Orchid\Layouts;

use App\Models\Template;
use Illuminate\Http\Request;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Listener;
use Orchid\Screen\Repository;
use Orchid\Support\Facades\Layout;

class SelectTemplateListener extends Listener
{
    /**
     * List of field names for which values will be listened.
     *
     * @var string[]
     */
    protected $targets = ['post.template_id'];

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    protected function layouts(): iterable
    {
        $fields = [
            Input::make('post.name')
                ->type('text')
                ->required()
                ->title('Название'),
            Select::make('post.template_id')
                ->fromModel(Template::class, 'name', 'id')
                ->title('Шаблон'),
        ];

        foreach (Template::find($this->query->get('post.template_id'))->properties as $property) {
            $fields[] = Input::make("post.properties.{$property->id}")
                ->title($property->name)
                ->value($property->data?->user_data);
        }

        return [Layout::rows($fields)];
    }

    /**
     * Update state
     *
     * @param \Orchid\Screen\Repository $repository
     * @param \Illuminate\Http\Request  $request
     *
     * @return \Orchid\Screen\Repository
     */
    public function handle(Repository $repository, Request $request): Repository
    {
        return $repository
            ->set('post.name', $request->input('post.name'))
            ->set('post.template_id', $request->input('post.template_id'));
    }
}
