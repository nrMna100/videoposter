<?php

namespace App\Orchid\Screens\Property;

use App\Models\Font;
use App\Models\Property;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;

class PropertyEditScreen extends Screen
{
    public $property;

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(Property $property): iterable
    {
        $property->load('attachments');

        return [
            'property' => $property,
            'color' => $property->color()->first(),
            'data' => $property->data()->first(),
            'position' => $property->position()->first()
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Редактирование элемента - ' . $this->property->name;
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [];
    }

    /**
     * The screen's layout elements.
     *
     * @return Layout[]|string[]
     * @throws BindingResolutionException
     */
    public function layout(): iterable
    {
        return [
            Layout::block(Layout::rows([
                Group::make([
                    Input::make('property.name')
                        ->required()
                        ->title('Название'),
                ])
            ]))
                ->title('Общая информация')
                ->commands(
                    Button::make('Сохранить')
                        ->icon('save')
                        ->method('save')
                        ->type(Color::BASIC)
                ),
            Layout::block(Layout::rows([
                Upload::make('property.attachments')
            ]))
                ->title('Информация о картинке')
                ->commands(
                    Button::make('Сохранить')
                        ->icon('save')
                        ->method('save')
                        ->type(Color::BASIC)
                ),
            Layout::block(Layout::rows([
                Group::make([
                    Input::make('color.bg_color')
                        ->title('Цвет фона')
                        ->type('color'),
                    Input::make('color.border_color')
                        ->title('Цвет обводки')
                        ->type('color'),
                    Input::make('color.font_color')
                        ->title('Цвет текста')
                        ->type('color'),
                    ]),
                Group::make([
                    Input::make('color.bg_transparency')
                        ->min(0)
                        ->max(100)
                        ->title('Прозрачность фона')
                        ->type('number'),
                    Input::make('color.border_transparency')
                        ->min(0)
                        ->max(100)
                        ->title('Прозрачность обводки')
                        ->type('number'),
                    Input::make('color.font_transparency')
                        ->min(0)
                        ->max(100)
                        ->title('Прозрачность текста')
                        ->type('number'),
                ])
            ]))
                ->title('Информация о цвете')
                ->description('Прозрачность: <br>0 - полностью прозрачный <br>100 - полностью НЕпрозрачный')
                ->commands(
                    Button::make('Сохранить')
                        ->icon('save')
                        ->method('save')
                        ->type(Color::BASIC)
                ),
            Layout::block(Layout::rows([
                Group::make([
                    Input::make('data.font_size')
                        ->min(1)
                        ->title('Размер текста')
                        ->type('number'),
                    Input::make('data.border_width')
                        ->min(0)
                        ->title('Толщина обводки')
                        ->type('number'),
                    Input::make('data.rotation')
                        ->min(-360)
                        ->max(360)
                        ->title('Радиус поворота')
                        ->type('number'),
                ]),
                Group::make([
                    Input::make('data.rx')
                        ->min(0)
                        ->title('X радиус обводки')
                        ->type('number'),
                    Input::make('data.ry')
                        ->min(0)
                        ->title('Y радиус обводки')
                        ->type('number'),
                    Relation::make('property.font_id')
                        ->fromModel(Font::class, 'name', 'id')
                        ->allowEmpty()
                        ->title('Шрифт')
                ])
            ]))
                ->title('Информация о свойствах')
                ->commands(
                    Button::make('Сохранить')
                        ->icon('save')
                        ->method('save')
                        ->type(Color::BASIC)
                ),
            Layout::block(Layout::rows([
                Group::make([
                    Input::make('position.x1')
                        ->min(0)
                        ->title('X1 координата')
                        ->type('number'),
                    Input::make('position.y1')
                        ->min(0)
                        ->title('Y1 координата')
                        ->type('number'),
                    Input::make('position.x2')
                        ->min(0)
                        ->title('X2 координата')
                        ->type('number'),
                    Input::make('position.y2')
                        ->min(0)
                        ->title('Y2 координата')
                        ->type('number'),
                ]),
                Select::make('position.gravity')
                    ->options([
                        1 => 'Верх лево',
                        2 => 'Верх центр',
                        3 => 'Верх право',
                        4 => 'Лево центр',
                        5 => 'Центр',
                        6 => 'Право центр',
                        7 => 'Низ лево',
                        8 => 'Низ центр',
                        9 => 'Низ право'
                    ])
                    ->title('Нулевая точка координат')
            ]))
                ->title('Информация о позиции')
                ->description('x1y1 - верхний левый угол <br>x2y2 - нижний правый угол')
                ->commands(
                    Button::make('Сохранить')
                        ->icon('save')
                        ->method('save')
                        ->type(Color::BASIC)
                ),
        ];
    }

    public function save(Property $property, Request $request): RedirectResponse | null
    {

        if ($request->get('position')) {
            $position = $request->get('position');

            if (isset($position['x1']) && isset($position['x2']) && $position['x2'] < $position['x1']) {
                Alert::error('Координата x1 должна быть меньше x2');

                return Redirect::back()->withInput($request->all());
            }
            if (isset($position['y1']) && isset($position['y2']) && $position['y2'] < $position['y1']) {
                Alert::error('Координата y1 должна быть меньше y2');

                return Redirect::back()->withInput($request->all());
            }
        }

        $color = $property->color()->firstOrNew();
        $data = $property->data()->firstOrNew();
        $position = $property->position()->firstOrNew();

        $color->property_id = $property->id;
        $data->property_id = $property->id;
        $position->property_id = $property->id;

        $color->fill($request->get('color'))->save();
        $data->fill($request->get('data'))->save();
        $position->fill($request->get('position'))->save();

        $property->fill($request->get('property'))->save();
        $property->attachments()->syncWithoutDetaching(
            $request->input('property.attachments', [])
        );

        Alert::success('Элемент успешно отредактирован');
        return null;
    }
}
