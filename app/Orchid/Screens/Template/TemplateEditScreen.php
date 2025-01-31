<?php

namespace App\Orchid\Screens\Template;

use App\Models\Property;
use App\Models\PropertyColor;
use App\Models\Template;
use App\Orchid\Fields\NamedGroup;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;

class TemplateEditScreen extends Screen
{
    public $template;

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(Template $template): iterable
    {
        return [
            'template' => $template,
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return "Редактировать шаблон «{$this->template->name}»";
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Button::make('Сохранить')
                ->icon('save')
                ->method('saveTemplate'),
            Button::make('Добавить элемент')
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::rows([
                Input::make('template.name')
                    ->type('text')
                    ->required()
                    ->title('Название'),
                ...$this->getColorProperties()
            ]),
        ];
    }

    public function getColorProperties()
    {
        $inputGroups = [];
        $allColorsNames = [
            [
                'bg_color',
                'Фон'
            ],
            [
                'text_color',
                'Текст'
            ],
            [
                'border_color',
                'Рамка'
            ],
        ];

        foreach ($this->template->properties as $property) {
            $colorFields = [];

            switch ($property->type->name) {
                case 'text':
                    $colorFields[] = $this->getColorFields($property, [$allColorsNames[1]]);
                    break;
                case 'circle':
                    $colorFields[] = $this->getColorFields($property, [$allColorsNames[0], $allColorsNames[2]]);
                    break;
                case 'stroke':
                    $colorFields[] = $this->getColorFields($property, [$allColorsNames[1]]);
            }

            $inputGroups[] = NamedGroup::make(array_merge(...$colorFields))->name($property->name);

        }

        return $inputGroups;
    }

    public function getColorFields(Property $property, array $necessaryColors): array
    {
        $colorFields = [];

        foreach ($necessaryColors as $color) {
            $colorFields[] = Input::make("template.properties.{$property->id}.colors.{$property->color->id}.$color[0]")
                ->type('color')
                ->title($color[1])
                ->value($property->color[$color[0]])
            ;
        }

        return $colorFields;
    }

    public function saveTemplate(Template $template, Request $request): void
    {
        $data = $request->get('template');

        $template->fill(['name' => $data['name']])->save();

        if (isset($data['properties'])) {
            foreach ($data['properties'] as $propertyId => $propertyData) {

                if (isset($propertyData['colors'])) {
                    foreach ($propertyData['colors'] as $colorId => $colors) {
                        $propertyColor = PropertyColor::find($colorId);

                        if ($propertyColor) {
                            $propertyColor->fill($colors)->save();
                        }
                    }
                }

            }
        }

        Alert::success('Шаблон успешно обновлён');
    }
}
