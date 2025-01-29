<?php

namespace App\Orchid\Screens\Post;

use App\Models\Post;
use App\Models\Property;
use App\Orchid\Layouts\SelectTemplateListener;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Screen;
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
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return $this->post->exists ? "Редактировать пост «{$this->post->name}»" : "Создать посты";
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
        return [
            Layout::split([
                SelectTemplateListener::class,
            ])
        ];
    }

    /* TODO */
    public function savePost(Post $post, Request $request): void
    {
        $data = $request->get('post');

        $post->fill([
            'name' => $data['name'],
            'template_id' => $data['template_id']
        ])->save();

        if (isset($data['properties'])) {
            foreach ($data['properties'] as $propertyId => $propertyData) {

                $property = Property::find($propertyId);

                if ($property) {

                }
            }
        }

        Alert::success('Пост успешно обновлён');
    }
}
