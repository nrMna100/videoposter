<?php

namespace App\Orchid\Screens\Product;

use App\Models\Country;
use App\Models\Product;
use App\Models\Theme;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;
use ReflectionException;

class ProductListScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [
            'products' => Product::defaultSort('city_ru', 'asc')->paginate()
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return __('Tour list');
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
                ->method('addOrEditProduct')
                ->modal('addOrEditProductModal')
                ->modalTitle('Добавление тура')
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
            Layout::modal('addOrEditProductModal',
                Layout::rows([
                    Select::make('product.country_id')
                        ->fromModel(Country::class, 'name_ru', 'id')
                        ->title('Страна'),
                    TextArea::make('product.description')
                        ->rows(5)
                        ->title('Описание'),
                    Input::make('product.city_kz')
                        ->title('Город (KZ)'),
                    Input::make('product.city_ru')
                        ->title('Город (RU)'),
                    Select::make('product.theme_id')
                        ->fromModel(Theme::class, 'name', 'id')
                        ->title('Тема'),
                ]))
                ->async('asyncGetProduct')
                ->title('Добавление тура')
                ->applyButton('Сохранить'),
            Layout::table('products', [
                TD::make('country_id', 'Страна')
                    ->render(function ($product) {
                        return $product->country()->first()?->name_ru;
                    }),
                TD::make('city_kz', 'Город (KZ)')
                    ->render(function ($product) {
                        return ModalToggle::make($product->city_kz)
                                    ->asyncParameters([
                                        'id' => $product->id
                                    ])
                                    ->method('addOrEditProduct')
                                    ->modal('addOrEditProductModal')
                                    ->modalTitle('Редактирование тура');
                    }),
                TD::make('city_ru', 'Город (RU)')
                    ->render(function ($product) {
                        return ModalToggle::make($product->city_ru)
                                    ->asyncParameters([
                                        'id' => $product->id
                                    ])
                                    ->method('addOrEditProduct')
                                    ->modal('addOrEditProductModal')
                                    ->modalTitle('Редактирование тура');
                    }),
                TD::make('id', 'Действия')
                    ->render(function ($product) {
                        return DropDown::make('')
                            ->icon('three-dots-vertical')
                            ->list([
                                Link::make('Подробнее')
                                    ->icon('ticket-detailed')
                                    ->route('platform.product.edit', $product->id),
                                ModalToggle::make('Редактировать')
                                    ->asyncParameters([
                                        'id' => $product->id
                                    ])
                                    ->icon('pencil')
                                    ->method('addOrEditProduct')
                                    ->modal('addOrEditProductModal')
                                    ->modalTitle('Редактирование тура'),
                                Button::make('Удалить')
                                    ->icon('trash3')
                                    ->method('deleteProduct')
                                    ->parameters([
                                        'id' => $product->id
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

    public function asyncGetProduct(Request $request):array
    {
        if ($request->has('id')) {
            $product = Product::find($request->get('id'));

            return [
                'product' => [
                    'country_id' => $product->country_id,
                    'description' => $product->description,
                    'city_kz' => $product->city_kz,
                    'city_ru' => $product->city_ru,
                    'theme_id' => $product->theme_id,
                ]
            ];
        }

        return [];
    }

    public function addOrEditProduct(Request $request):void
    {
        $product = $request->has('id') ? Product::find($request->get('id')) : new Product();
        $data = $request->get('product');

        $product->fill($data)->save();

        if ($request->has('id')) {
            Alert::success('Тур успешно обновлён');
        }
        else {
            Alert::success('Тур успешно добавлен');
        }
    }

    public function deleteProduct(Request $request):void
    {
        if ($request->has('id')) {
            Product::find($request->get('id'))->delete();
            Alert::success('Тур успешно удалён');
        }
    }
}
