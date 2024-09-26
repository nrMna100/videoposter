<?php

namespace App\Orchid\Screens\Country;

use App\Models\Country;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;
use ReflectionException;

class CountryListScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [
            'countries' => Country::defaultSort('name_ru', 'asc')->paginate()
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return __('Country list');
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
                ->method('addOrEditCountry')
                ->modal('addOrEditCountryModal')
                ->modalTitle('Добавление страны')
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
            Layout::modal('addOrEditCountryModal',
                Layout::rows([
                    Input::make('country.name_kz')
                        ->title('Название (KZ)'),
                    Input::make('country.name_ru')
                        ->title('Название (RU)'),
                    Upload::make('flag')
                        ->title('Флаг')
                ]))
                ->async('asyncGetCountry')
                ->title('Добавление страны')
                ->applyButton('Сохранить'),
            Layout::table('countries', [
                TD::make('id', 'Флаг')
                    ->render(function($country) {
                        $country->load('attachment');

                        if ($country->attachment()->first()) {
                            return "<img src='{$country->attachment()->first()->url()}'  style='height: 20px' alt='{$country->name_ru}'>";
                        }
                        return 'Нет флага';
                    })
                    ->width(150),
                TD::make('name_kz', 'Название (KZ)'),
                TD::make('name_ru', 'Название (RU)'),
                TD::make('id', 'Действия')
                    ->render(function ($country) {
                        return DropDown::make('')
                            ->icon('three-dots-vertical')
                            ->list([
                                ModalToggle::make('Редактировать')
                                    ->asyncParameters([
                                        'id' => $country->id
                                    ])
                                    ->icon('pencil')
                                    ->method('addOrEditCountry')
                                    ->modal('addOrEditCountryModal')
                                    ->modalTitle('Редактирование страны'),
                                Button::make('Удалить')
                                    ->icon('trash3')
                                    ->method('deleteCountry')
                                    ->parameters([
                                        'id' => $country->id
                                    ])
                            ]);
                    })
                    ->alignRight(),
                TD::make('created_at', 'Дата создания')
                    ->usingComponent(DateTimeSplit::class)
                    ->width(150)
                    ->alignRight(),
                TD::make('updated_at', 'Дата изменения')
                    ->usingComponent(DateTimeSplit::class)
                    ->width(150)
                    ->alignRight(),
            ])
        ];
    }

    public function asyncGetCountry(Request $request):array
    {
        if ($request->has('id')) {
            $country = Country::find($request->get('id'));
            $country->load('attachment');

            return [
                'country' => [
                    'name_kz' => $country->name_kz,
                    'name_ru' => $country->name_ru
                ],
                'flag' => $country->attachment()->get()
            ];
        }

        return [];
    }

    public function addOrEditCountry(Request $request):void
    {
        $country = $request->has('id') ? Country::find($request->get('id')) : new Country();
        $data = $request->get('country');

        $country->fill($data)->save();

        $country->attachment()->syncWithoutDetaching(
            $request->input('flag', [])
        );

        if ($request->has('id')) {
            Alert::success('Товар успешно обновлён');
        }
        else {
            Alert::success('Товар успешно добавлен');
        }
    }

    public function deleteCountry(Request $request):void
    {
        if ($request->has('id')) {
            $country = Country::find($request->get('id'));
            $country->attachments->each->delete();
            $country->delete();
            Alert::success('Страна успешно удалена');
        }
    }
}
