<?php

namespace App\Orchid\Screens\Post;

use App\Models\Post;
use App\Models\PropertyText;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;

class PostEditScreen extends Screen
{
    public $post;
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(Post $post): iterable
    {
        return [
            'post' => $post,
            'property_texts' => $post->property_texts,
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
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Button::make('Сохранить')
                ->icon('save')
                ->method('savePost')
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        $templateFields = [
            Input::make('post.name')
                ->required()
                ->max(255)
                ->title('Название'),
        ];

        foreach ($this->post->property_texts as $property_text) {
            $adjusted_property_text_id = $property_text->id - 1;
            $templateFields[] = Input::make("property_texts.{$adjusted_property_text_id}.text")
                ->required()
                ->max(255)
                ->title($property_text->property?->name)
            ;
        }

        return [
            Layout::split([[
                Layout::rows($templateFields),
                Layout::legend('post', [
                    Sight::make('media', 'Медиа')
                        ->render(function ($post) {
                            $result = "<div class='d-flex align-items-center'>";
                            $result .= '<div class="me-2">';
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

                            $result .= "</div>";

                            return $result;
                        })
                    ])
                ]
            ])
        ];
    }

    public function savePost(Request $request): void
    {
        $this->post->update(["name" => $request->input('post.name')]);

        foreach ($request->input('property_texts') as $id => $data) {
            $real_property_text_id = $id + 1;
            $propertyText = PropertyText::find($real_property_text_id);

            if ($propertyText->exists()) {
                $propertyText->update(["text" => $data['text']]);
            }
        }

        Alert::success('Пост успешно обновлён');
    }
}
