<?php

namespace App\Orchid\Screens\Product;

use App\Helpers\ImagickHelper;
use App\Helpers\PostHelper;
use App\Helpers\TelegramHelper;
use App\Models\Country;
use App\Models\Product;
use App\Models\ProductCity;
use App\Models\Theme;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\Currency;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;
use ReflectionException;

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
        $product->load('attachment');
        $image_posts = [];
        $video_posts = [];
        foreach ($product->attachment()->where('group', 'images')->get() as $a) {
            foreach(Storage::files("posts/image/{$product->id}/{$a->id}") as $image) {
                $image_posts[] = (object)[
                    'url' => "/storage/{$image}"
                ];
            }
        }
        foreach ($product->attachment()->where('group', 'videos')->get() as $a) {
            foreach(Storage::files("posts/video/{$product->id}/{$a->id}") as $video) {
                $video_posts[] = (object)[
                    'url' => "/storage/{$video}"
                ];
            }
        }

        return [
            'product' => $product,
            'cities' => $product->cities()->get(),
            'images' => $product->attachment()->where('group', 'images')->get(),
            'videos' => $product->attachment()->where('group', 'videos')->get(),
            'image_posts' => $image_posts,
            'video_posts' => $video_posts,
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
            ModalToggle::make('Добавить город')
                ->icon('file-plus')
                ->method('addOrEditProductCity')
                ->modal('addOrEditProductCityModal'),
            Button::make('Сгенерировать посты')
                ->icon('file-image')
                ->method('generatePosts'),
            Button::make('Сохранить')
                ->icon('save')
                ->method('saveProduct'),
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
                    TextArea::make('product.description_kz')
                        ->title('Описание (KZ)')
                        ->rows(5),
                    TextArea::make('product.description_ru')
                        ->title('Описание (RU)')
                        ->rows(5),
                    Input::make('product.city_kz')
                        ->title('Город (KZ)'),
                    Input::make('product.city_ru')
                        ->title('Город (RU)'),
                    Select::make('product.theme_id')
                        ->fromModel(Theme::class, 'name', 'id')
                        ->title('Тема'),
                ]),
                Layout::accordion([
                    'Города отправления' => Layout::table('cities', [
                        TD::make('name_ru', 'Название'),
                        TD::make('night_count', 'Количество ночей'),
                        TD::make('date', 'Дата'),
                        TD::make('cost', 'Стоимость')->usingComponent(Currency::class, decimals: 0, thousands_separator: ' ', after: '₸'),
                        TD::make('id', 'Действия')->render(function ($city) {
                            return DropDown::make('')
                                ->icon('three-dots-vertical')
                                ->list([
                                    ModalToggle::make('Редактировать')
                                        ->asyncParameters([
                                            'id' => $city->id
                                        ])
                                        ->icon('pencil')
                                        ->method('addOrEditProductCity')
                                        ->modal('addOrEditProductCityModal')
                                        ->modalTitle('Редактирование города'),
                                        Button::make('Удалить')
                                            ->icon('trash3')
                                            ->method('deleteProductCity')
                                            ->parameters([
                                                'id' => $city->id
                                            ])
                                ]);
                        })->alignRight()
                    ]),
                    'Фотографии' => Layout::rows([
                        Upload::make('images')
                            ->acceptedFiles('image/*')
                            ->groups('images')
                    ]),
                    'Видео' => Layout::rows([
                        Upload::make('videos')
                            ->acceptedFiles('video/*')
                            ->groups('videos')
                    ]),
                    'Фото посты' => Layout::view('product.post.images'),
                    'Видео посты' => Layout::view('product.post.videos'),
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

    public function addOrEditProductCity(Product $product, Request $request):void
    {
        $city = $request->has('id') ? ProductCity::find($request->get('id')) : new ProductCity();
        $data = $request->get('city');
        $data['product_id'] = $product->id;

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

        $product->attachment()->syncWithoutDetaching(
            $request->input('images', [])
        );

        $product->attachment()->syncWithoutDetaching(
            $request->input('videos', [])
        );

        Alert::success('Тур успешно обновлён');
    }

    public function generatePosts(Product $product):void
    {
        $product->load('attachment');
        foreach ($product->attachment()->where('group', 'images')->get() as $a) {
            $imagick_helper = new ImagickHelper($product, $a);
            $imagick_helper->createPost('image');
        }
        foreach ($product->attachment()->where('group', 'videos')->get() as $a) {
            $imagick_helper = new ImagickHelper($product, $a);
            $imagick_helper->createPost('video');
        }

        Alert::success('Посты успешно сгенерированы');
    }

    public function sendImagePost(string $url):void
    {
        $tg_helper = new TelegramHelper();
        $tg_helper->sendPhoto($url);
    }

    public function sendVideoPost(string $url):void
    {
        $tg_helper = new TelegramHelper();
        $tg_helper->sendVideo($url);
    }
}
