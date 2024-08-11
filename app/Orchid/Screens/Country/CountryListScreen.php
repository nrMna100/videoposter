<?php

namespace App\Orchid\Screens\Country;

use App\Models\Country;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Fields\Input;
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
                ]))
                ->async('asyncGetCountry')
                ->title('Добавление страны')
                ->applyButton('Сохранить'),
            Layout::table('countries', [
                TD::make('name_kz', 'Название (KZ)'),
                TD::make('name_ru', 'Название (RU)'),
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

            return [
                'country' => [
                    'name_kz' => $country->name_kz,
                    'name_ru' => $country->name_ru
                ]
            ];
        }

        return [];
    }

    public function addOrEditCountry(Request $request):void
    {
        $country = $request->has('id') ? Country::find($request->get('id')) : new Country();
        $data = $request->get('country');

        $country->fill($data)->save();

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
            Country::find($request->get('id'))->delete();
            Alert::success('Страна успешно удалена');
        }
    }
}
