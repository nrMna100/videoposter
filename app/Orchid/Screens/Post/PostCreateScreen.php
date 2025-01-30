<?php

namespace App\Orchid\Screens\Post;

use App\Models\Post;
use App\Models\Template;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;

class PostCreateScreen extends Screen
{
    public $template_id;
    public $new_posts;

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [
            'template_id' => request()->query('template_id'),
            'new_posts' => Post::where('is_new', true)->where('template_id', request()->query('template_id'))->get(),
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return "Создать посты";
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Link::make('Добавить')
                ->icon('plus')
                ->route('platform.posts.create.select_media', ['template_id' => $this->template_id]),
            Button::make('Сгенерировать')
                ->method("generate")
                ->icon('arrow-repeat')
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        $template = Template::find($this->template_id);

        if ($template->exists) {
            $templateFields = [
                TD::make('media', "Медиа")
                ->render(function ($post) {
                    $result = "<p class='mb-2'>{$post->media->name}</p>";

                    $result .= "<div class='mb-2'>";
                    if ($post->media->extension === 'mp4') {
                        $result .= "<a href='{$post->media->url()}' data-fancybox>";
                        $result .= "<video src='{$post->media->url()}' style='max-height: 100px' class='img-fluid'></video>";
                        $result .= "</a>";
                    } else {
                        $result .= "<a class='mb-2' href='{$post->media->url()}' data-fancybox>";
                        $result .= "<img src='{$post->media->url()}' style='max-height: 100px' class='img-fluid' alt='{$post->media->name}'/>";
                        $result .= "</a>";
                    }
                    $result .= "</div>";

                    $result .= Link::make("Редактировать")
                        ->icon('pencil')
                        ->route('platform.posts.create.select_media', ['template_id' => $this->template_id, 'post_id' => $post->id]);

                    return $result;
                }),
                TD::make('name', "Название")
                    ->render(function ($post) {
                        return Input::make("post.name.{$post->id}")
                            ->value($post->name);
                }),
            ];

            foreach ($template->properties as $property) {
                $id = $property->id;
                $templateFields[] = TD::make("post.template.properties.{$property->id}", $property->name)
                    ->render(function ($post) use ($id) {
                        return Input::make("post.template.input.properties.{$id}");
                    });
            }

            $templateFields[] = TD::make('actions', "Действия")
                    ->render(function ($post) {
                        return Button::make('Удалить')
                            ->icon('trash')
                            ->confirm("Вы уверены, что хотите удалить пост?")
                            ->method('deleteRecord', [
                                'id' => $post->id,
                            ]);
                    });
        }

        return [
            Layout::table('new_posts', $templateFields)
        ];
    }

    public function deleteRecord(int $id)
    {
        $post = Post::find($id); // Use the correct model (Post instead of Template)
        if ($post) {
            $post->delete();
            Alert::success("Пост был успешно удален.");
        } else {
            Alert::error("Пост не найден.");
        }
    }

    /*TODO*/
    public function generate(Request $request): void
    {
        // Dynamically create validation rules for each post and its inputs
        $rules = [];
        foreach ($this->new_posts as $post) {
            if ($request->input("post_name_{$post->id}")) {
                $post->update(["name" => $request->input("post_name_{$post->id}")]);
            }
            $rules["post_name_{$post->id}"] = 'required'; // Validate the post name
            foreach ($post->template->properties as $property) {
                $rules["post.template.input.properties.{$property->id}.{$post->id}"] = 'required'; // Validate each property
            }
        }

        // Validate the request data
        $request->validate($rules);

        // If validation passes, proceed with the generation logic
        foreach ($this->new_posts as $new_post) {
            $new_post->update(["is_new" => false]);
        }

        Alert::success("Посты успешно сгенерированы.");
    }
}
