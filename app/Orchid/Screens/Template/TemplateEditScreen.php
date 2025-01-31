<?php

namespace App\Orchid\Screens\Template;

use App\Models\Property;
use App\Models\PropertyColor;
use App\Models\Template;
use App\Orchid\Fields\NamedGroup;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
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
            'properties' => $template->properties()->sorted()->get()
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
            ModalToggle::make('Добавить элемент')
                ->icon('plus-square')
                ->method('addProperty')
                ->modal('addPropertyModal')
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
            Layout::modal('addPropertyModal', [
                Layout::rows([
                    Input::make('property.name')
                        ->title('Название'),
                    Select::make('property.type')
                        ->options([
                            'image' => 'Картинка',
                            'circle' => 'Круг',
                            'rectangle' => 'Прямоугольник',
                            'text' => 'Текст',
                        ])
                        ->title('Тип'),
                ])
            ])
                ->applyButton('Добавить')
                ->title('Добавление элемента'),

            Layout::rows([
                Input::make('template.name')
                    ->type('text')
                    ->required()
                    ->title('Название')
            ]),
            Layout::sortable('properties', [
                Sight::make('name')->render(fn($property) =>
                    Link::make($property->name)
                        ->icon('box-arrow-in-right')
                        ->route('property.edit', $property)
                ),
                Sight::make('type')->render(fn($property) =>
                    match ($property->type) {
                        'image' => 'Картинка',
                        'circle' => 'Круг',
                        'rectangle' => 'Прямоугольник',
                        'text' => 'Текст',
                    }
                )
            ])
        ];
    }

    public function addProperty(Request $request):void
    {
        $property = new Property();
        $property->fill($request->get('property'));
        $property->template_id = $this->template->id;
        $property->save();

        Alert::success('Элемент успешно добавлен');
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
