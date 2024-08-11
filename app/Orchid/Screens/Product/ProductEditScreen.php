<?php

namespace App\Orchid\Screens\Product;

use App\Models\Country;
use App\Models\Product;
use App\Models\ProductCity;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;

class ProductEditScreen extends Screen
{
    public $product;

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(Product $product): iterable
    {
        return [
            'product' => $product,
            'cities' => ProductCity::sorted()->get()
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Информация о туре - ' . $this->product->city_ru . ' ('.$this->product->country()->first()?->name_ru.')';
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
                ->method('saveProduct'),
            ModalToggle::make('Добавить город')
                ->icon('plus-square')
                ->method('addOrEditProductCity')
                ->modal('addOrEditProductCityModal')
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
            Layout::modal('addOrEditProductCityModal',
                Layout::rows([
                    Input::make('city.name_kz')
                        ->title('Название (KZ)'),
                    Input::make('city.name_ru')
                        ->title('Название (RU)'),
                    Input::make('city.night_count')
                        ->title('Количество ночей')
                        ->type('number')
                        ->min(0)
                        ->max(30),
                    Input::make('city.date')
                        ->title('Дата вылета')
                        ->type('date'),
                    Input::make('city.cost')
                        ->title('Стоимость')
                        ->type('number')
                        ->min(0)
                        ->max(9999999999),
                ])
            )
                ->async('asyncGetProductCity')
                ->title('Добавление города отправления')
                ->applyButton('Сохранить'),
            Layout::split([
                Layout::rows([
                    Select::make('product.country_id')
                        ->fromModel(Country::class, 'name_ru', 'id')
                        ->title('Страна'),
                    TextArea::make('product.description')
                        ->title('Описание')
                        ->rows(5),
                    Input::make('product.city_kz')
                        ->title('Город (KZ)'),
                    Input::make('product.city_ru')
                        ->title('Город (RU)'),
                ]),
                Layout::accordion([
                    'Города отправления' => Layout::sortable('cities', [
                        Sight::make('name_ru'),
                        Sight::make('night_count'),
                        Sight::make('date'),
                        Sight::make('cost'),
                    ]),
                ]),
            ])->ratio('40/60')
        ];
    }

    public function asyncGetProductCity(Request $request):array
    {
        if ($request->has('id')) {
            $city = ProductCity::find($request->get('id'));

            return [
                'city' => [
                    'name_kz' => $city->name_kz,
                    'name_ru' => $city->name_ru,
                    'night_count' => $city->night_count,
                    'date' => $city->date,
                    'cost' => $city->cost,
                ]
            ];
        }

        return [];
    }

    public function addOrEditProductCity(Request $request):void
    {
        $city = $request->has('id') ? ProductCity::find($request->get('id')) : new ProductCity();
        $data = $request->get('city');

        $city->fill($data)->save();

        if ($request->has('id')) {
            Alert::success('Город успешно обновлён');
        }
        else {
            Alert::success('Город успешно добавлен');
        }
    }

    public function deleteProductCity(Request $request):void
    {
        if ($request->has('id')) {
            ProductCity::find($request->get('id'))->delete();
            Alert::success('Город успешно удалён');
        }
    }

    public function saveProduct(Product $product, Request $request):void
    {
        $data = $request->get('product');
        $product->fill($data)->save();
        Alert::success('Тур успешно обновлён');
    }
}
