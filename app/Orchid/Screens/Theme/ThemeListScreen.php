<?php

namespace App\Orchid\Screens\Theme;

use App\Models\Theme;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\Boolean;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;
use ReflectionException;

class ThemeListScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [
            'themes' => Theme::paginate()
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Список тем';
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Добавить')
                ->icon('plus-square')
                ->method('addOrEditTheme')
                ->modal('addOrEditThemeModal')
                ->modalTitle('Добавление темы')
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return Layout[]|string[]
     * @throws ReflectionException
     */
    public function layout(): iterable
    {
        return [
            Layout::modal('addOrEditThemeModal',
                Layout::rows([
                    Switcher::make('theme.is_active')
                        ->sendTrueOrFalse()
                        ->title('Активность'),
                    Input::make('theme.name')
                        ->title('Название'),
                    Select::make('theme.template')
                        ->options([
                            1 => 'Вылет из двух городов',
                            2 => 'Два вылета из одного города'
                        ])
                        ->title('Шаблон'),
                    Input::make('theme.title_color')
                        ->type('color')
                        ->title('Цвет текста заголовка'),
                    Input::make('theme.description_color')
                        ->type('color')
                        ->title('Цвет текста описания'),
                    Input::make('theme.departure_background')
                        ->type('color')
                        ->title('Цвет фона отправления'),
                    Input::make('theme.departure_background_transparency')
                        ->type('range')
                        ->min(0)
                        ->max(100)
                        ->step(10)
                        ->title('Прозрачность фона отправления'),
                    Input::make('theme.departure_color')
                        ->type('color')
                        ->title('Цвет текста отправления'),
                    Input::make('theme.destination_background')
                        ->type('color')
                        ->title('Цвет фона прибытия'),
                    Input::make('theme.destination_background_transparency')
                        ->type('range')
                        ->min(0)
                        ->max(100)
                        ->step(10)
                        ->title('Прозрачность фона прибытия'),
                    Input::make('theme.destination_color')
                        ->type('color')
                        ->title('Цвет текста прибытия'),
                    Input::make('theme.date_background')
                        ->type('color')
                        ->title('Цвет фона даты'),
                    Input::make('theme.date_background_transparency')
                        ->type('range')
                        ->min(0)
                        ->max(100)
                        ->step(10)
                        ->title('Прозрачность фона даты'),
                    Input::make('theme.date_color')
                        ->type('color')
                        ->title('Цвет текста даты'),
                    Input::make('theme.price_background')
                        ->type('color')
                        ->title('Цвет фона цены'),
                    Input::make('theme.price_background_transparency')
                        ->type('range')
                        ->min(0)
                        ->max(100)
                        ->step(10)
                        ->title('Прозрачность фона цены'),
                    Input::make('theme.price_color')
                        ->type('color')
                        ->title('Цвет текста цены'),
                ]))
                ->async('asyncGetTheme')
                ->title('Добавление темы')
                ->applyButton('Сохранить'),
            Layout::modal('previewThemeModal',
                Layout::view('theme.preview'))
                ->async('asyncGetTheme')
                ->size('modal-theme')
                ->title('Предпросмотр темы')
                ->withoutApplyButton(),
            Layout::table('themes', [
                TD::make('is_active', '')
                    ->usingComponent(Boolean::class)
                    ->width(50),
                TD::make('name', 'Название'),
                TD::make('template', 'Шаблон')->render(function($theme) {
                    return match($theme->template) {
                      1 => 'Вылет из двух городов',
                      2 => 'Два вылета из одного города',
                    };
                }),
                TD::make('id', 'Палитра')->render(function ($theme) {
                    return "
                        <span style='color:{$theme->title_color}; cursor: help;' title='Цвет текста заголовка'>■</span>
                        <span style='color:{$theme->description_color}; cursor: help;' title='Цвет текста описания'>■</span>
                        <span style='color:{$theme->departure_background}; cursor: help;' title='Цвет фона отправления'>■</span>
                        <span style='color:{$theme->departure_color}; cursor: help;' title='Цвет текста отправления'>■</span>
                        <span style='color:{$theme->destination_background}; cursor: help;' title='Цвет фона прибытия'>■</span>
                        <span style='color:{$theme->destination_color}; cursor: help;' title='Цвет текста прибытия'>■</span>
                        <span style='color:{$theme->date_background}; cursor: help;' title='Цвет фона даты'>■</span>
                        <span style='color:{$theme->date_color}; cursor: help;' title='Цвет текста даты'>■</span>
                        <span style='color:{$theme->price_background}; cursor: help;' title='Цвет фона цены'>■</span>
                        <span style='color:{$theme->price_color}; cursor: help;' title='Цвет текста цены'>■</span>
                    ";
                }),
                TD::make('id', 'Действия')
                    ->render(function ($theme) {
                        return DropDown::make('')
                            ->icon('three-dots-vertical')
                            ->list([
                                ModalToggle::make('Редактировать')
                                    ->asyncParameters([
                                        'id' => $theme->id
                                    ])
                                    ->icon('pencil')
                                    ->method('addOrEditTheme')
                                    ->modal('addOrEditThemeModal')
                                    ->modalTitle('Редактирование темы'),
                                ModalToggle::make('Предпросмотр')
                                    ->asyncParameters([
                                        'id' => $theme->id
                                    ])
                                    ->icon('eye')
                                    ->modal('previewThemeModal')
                                    ->modalTitle('Предпросмотр темы'),
                                Button::make('Удалить')
                                    ->icon('trash3')
                                    ->method('deleteTheme')
                                    ->parameters([
                                        'id' => $theme->id
                                    ])
                            ]);
                    })
                    ->alignRight(),
                TD::make('created_at', 'Дата создания')
                    ->usingComponent(DateTimeSplit::class)
                    ->width(150)
                    ->alignRight(),
                TD::make('updated_at', 'Дата изменения')
                    ->width(150)
                    ->usingComponent(DateTimeSplit::class)
                    ->alignRight(),
            ])
        ];
    }

    public function asyncGetTheme(Request $request):array
    {
        if ($request->has('id')) {
            $theme = Theme::find($request->get('id'));

            return [
                'theme' => [
                    'name' => $theme->name,
                    'template' => $theme->template,
                    'title_color' => $theme->title_color,
                    'description_color' => $theme->description_color,
                    'departure_background' => $theme->departure_background,
                    'departure_color' => $theme->departure_color,
                    'destination_background' => $theme->destination_background,
                    'destination_color' => $theme->destination_color,
                    'date_background' => $theme->date_background,
                    'date_color' => $theme->date_color,
                    'price_background' => $theme->price_background,
                    'price_color' => $theme->price_color,
                    'background_type' => $theme->background_type,
                    'departure_background_transparency' => $theme->departure_background_transparency,
                    'destination_background_transparency' => $theme->destination_background_transparency,
                    'date_background_transparency' => $theme->date_background_transparency,
                    'price_background_transparency' => $theme->price_background_transparency,
                ]
            ];
        }

        return [];
    }

    public function addOrEditTheme(Request $request):void
    {
        $theme = $request->has('id') ? Theme::find($request->get('id')) : new Theme();
        $data = $request->get('theme');

        $theme->fill($data)->save();

        if ($request->has('id')) {
            Alert::success('Тема успешно обновлена');
        }
        else {
            Alert::success('Тема успешно добавлена');
        }
    }

    public function deleteTheme(Request $request):void
    {
        if ($request->has('id')) {
            Theme::find($request->get('id'))->delete();
            Alert::success('Тема успешно удалена');
        }
    }

    public function previewTheme(Request $request):void {

    }
}
