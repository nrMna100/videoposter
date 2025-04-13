<?php

namespace App\Orchid\Screens\Post;

use App\Helpers\ImagickHelper;
use App\Models\Post;
use App\Models\Property;
use App\Models\PropertyText;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;

class PostEditScreen extends Screen
{
    public $post;
    public $properties;

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(Post $post): iterable
    {
        return [
            'post' => $post,
            'properties' => Property::where('type', 'text')
                ->where('template_id', $post->template_id)
                ->orderBy('order')->get(),
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return "Редактировать пост «{$this->post->name}»";
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Button::make('Сгенерировать')
                ->icon('cpu')
                ->method('generatePost'),
            Button::make('Сохранить')
                ->icon('save')
                ->method('savePost')
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return Layout[]|string[]
     */
    public function layout(): iterable
    {
        $fields = [
            Input::make('post.name')
                ->required()
                ->max(255)
                ->title('Название'),
        ];
        foreach ($this->properties as $property) {
            $fields[] = Input::make('property.' . $property->id)
                ->required()
                ->max(255)
                ->title($property->name)
                ->value($property->text()->where('post_id', $this->post->id)->first()?->text)
            ;
        }

        return [
            Layout::split([
                [
                    Layout::rows($fields),
                    Layout::legend('post', [
                        Sight::make('media', '')
                            ->render(function ($post) {
                                $result = '<div class="p-3">';
                                if ($post->media?->extension === 'mp4') {
                                    $result .= "<a href='{$post->media?->url()}' data-fancybox>";
                                    $result .= "<video src='{$post->media?->url()}' style='max-height: 150px'></video>";
                                } else {
                                    $result .= "<a href='{$post->media?->url()}' data-fancybox>";
                                    $result .= "<img src='{$post->media?->url()}' style='max-height: 150px' alt='{$post->media?->name}'/>";
                                }
                                $result .= "</a>";
                                $result .= "</div>";

                                $result .= Link::make('Редактировать')
                                    ->route('post.edit.media', $post->id);

                                return $result;
                            }),
                        ])->title('Медиафайл'),
                    Layout::rows([
                        Group::make([
                            Input::make('post.media_x1')
                                ->min(0)
                                ->title('X1 координата')
                                ->type('number'),
                            Input::make('post.media_y1')
                                ->min(0)
                                ->title('Y1 координата')
                                ->type('number'),
                            Input::make('post.media_x2')
                                ->min(0)
                                ->title('X2 координата')
                                ->type('number'),
                            Input::make('post.media_y2')
                                ->min(0)
                                ->title('Y2 координата')
                                ->type('number'),
                        ]),
                        Select::make('post.media_gravity')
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
                    ])->title('Информация о позиции медиафайла')
                ],
                Layout::view('post.render')
            ])
        ];
    }

    public function generatePost(Post $post):void
    {
        $imagick_helper = new ImagickHelper($post);
        $imagick_helper->generatePost();
    }

    public function savePost(Request $request): void
    {
        $this->post->update($request->get('post'));

        foreach ($request->get('property') as $id => $text) {
            $propertyText = PropertyText::where('property_id', $id)
                ->where('post_id', $this->post->id)
                ->firstOrNew();
            $propertyText->post_id = $this->post->id;
            $propertyText->property_id = $id;
            $propertyText->text = $text;
            $propertyText->save();
        }

        Alert::success('Пост успешно обновлён');
    }
}
