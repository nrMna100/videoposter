<?php

namespace App\Orchid\Screens\Post;

use App\Jobs\GeneratePost;
use App\Models\Post;
use App\Models\PropertyText;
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
    public $template;

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(Template $template): iterable
    {
        return [
            'template' => $template,
            'posts' => Post::where('is_new', true)
                ->where('template_id', $template->id)
                ->get(),
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return "Добавление постов по шаблону «{$this->template->name}»";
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
                ->icon('plus-square')
                ->route('post.add.media', $this->template),
            Button::make('Сохранить')
                ->icon('save')
                ->method('savePosts'),
            Button::make('Сгенерировать')
                ->icon('arrow-repeat')
                ->method('generatePosts')
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        if ($this->template->exists()) {
            $templateFields = [
                TD::make('media', 'Медиа')
                    ->render(function ($post) {
                        $result = "<div class='d-flex align-items-center'>";
                        $result .= '<div class="me-2">';
                        if ($post->media?->extension === 'mp4') {
                            $result .= "<a href='{$post->media?->url()}' data-fancybox>";
                            $result .= "<video src='{$post->media?->url()}' style='max-height: 36px' class='img-fluid'></video>";
                        } else {
                            $result .= "<a href='{$post->media?->url()}' data-fancybox>";
                            $result .= "<img src='{$post->media?->url()}' style='max-height: 36px' class='img-fluid' alt='{$post->media?->name}'/>";
                        }
                        $result .= "</a>";

                        $result .= "</div>";
                        $result .= Link::make('Редактировать')
                            ->route('post.edit.media', $post->id);
                        $result .= "</div>";

                        return $result;
                    })->width(190),
                TD::make('name', 'Название')
                    ->width(300)
                    ->render(function ($post) {
                        return Input::make("posts[{$post->id}][name]")
                            ->value($post->name);
                    }),
            ];

            foreach ($this->template->properties()->where('type', 'text')->get() as $property) {
                $propertyId = $property->id;

                $templateFields[] = TD::make("property.{$propertyId}", $property->name)
                    ->render(function ($post) use ($propertyId) {
                        $propertyText = PropertyText::where('post_id', $post->id)->where('property_id', $propertyId)->first();

                        return Input::make("posts[{$post->id}][properties][{$propertyId}]")
                            ->value($propertyText?->text);
                    })
                    ->width(300);
            }

            $templateFields[] = TD::make('actions', 'Действия')
                ->render(function ($post) {
                    return Button::make('Удалить')
                        ->icon('trash')
                        ->confirm('Вы уверены, что хотите удалить пост?')
                        ->method('deleteRecord', [
                            'id' => $post->id,
                        ]);
                })->alignRight()->width(150);
        } else {
            $templateFields = [];
        }

        return [
            Layout::table('posts', $templateFields)
        ];
    }

    public function deleteRecord(int $id):void
    {
        $post = Post::find($id);
        if ($post) {
            $post->delete();
            Alert::success('Пост был успешно удален.');
        } else {
            Alert::error('Пост не найден.');
        }
    }

    public function generatePosts(Request $request): void
    {
        $properties = $this->template->properties->pluck('name', 'id')->toArray();
        $customPropertyAttributes = [
            'posts' => 'Посты',
            'posts.*.name' => 'Название поста',
        ];

        foreach ($properties as $propertyId => $propertyName) {
            $customPropertyAttributes["posts.*.properties.$propertyId"] = $propertyName;
        }

        $validatedData = $request->validate([
            'posts' => 'required|array',
            'posts.*.name' => 'required|string|max:255',
            'posts.*.properties' => 'array',
            'posts.*.properties.*' => 'required|string|max:255',
        ], [
            'posts.required' => 'Необходимо создать хотя бы один пост.',
            'posts.*.name.required' => 'Название поста обязательно.',
            'posts.*.name.max' => 'Название поста не должно превышать 255 символов.',
            'posts.*.properties.*.required' => 'Название свойства :attribute обязательно.',
            'posts.*.properties.*.max' => 'Свойство :attribute не должно превышать 255 символов.',
        ], $customPropertyAttributes );

        foreach ($validatedData['posts'] as $postId => $postData) {
            if (!array_key_exists('properties', $postData)) continue;

            foreach ($postData['properties'] as $propertyId => $propertyValue) {
                $propertyText = PropertyText::where('post_id', $postId)->where('property_id', $propertyId);

                if ($propertyText->exists()) {
                    $propertyText->update(['text' => $propertyValue]);
                } else {
                    PropertyText::create([
                        'post_id' => $postId,
                        'property_id' => $propertyId,
                        'text' => $propertyValue,
                    ]);
                }
            }

            $post = Post::find($postId);
            $post->update([
                'name' => $postData['name'],
                'is_new' => false
            ]);

            GeneratePost::dispatch($post)->onQueue('generation');
        }

        Alert::success('Посты успешно сгенерированы.');
    }

    public function savePosts(Request $request):void
    {
        $properties = $this->template->properties->pluck('name', 'id')->toArray();
        $customPropertyAttributes = [
            'posts' => 'Посты',
            'posts.*.name' => 'Название поста',
        ];

        $validatedData = $request->validate([
            'posts' => 'required|array',
            'posts.*.name' => 'nullable|string|max:255',
            'posts.*.properties' => 'array',
        ], [
            'posts.required' => 'Необходимо создать хотя бы один пост.',
        ], $customPropertyAttributes );

        foreach ($validatedData as $propertyId => $propertyName) {
            $customPropertyAttributes["posts.*.properties.$propertyId"] = $propertyName;
        }

        foreach ($validatedData['posts'] as $postId => $postData) {
            if (!array_key_exists('properties', $postData)) continue;

            foreach ($postData['properties'] as $propertyId => $propertyValue) {
                if ($propertyValue) {
                    $propertyText = PropertyText::where('post_id', $postId)->where('property_id', $propertyId);

                    if ($propertyText->exists()) {
                        $propertyText->update(['text' => $propertyValue]);
                    } else {
                        PropertyText::create([
                            'post_id' => $postId,
                            'property_id' => $propertyId,
                            'text' => $propertyValue,
                        ]);
                    }
                }
            }

            if (isset($postData['name'])) {
                $post = Post::find($postId);
                $post->update([
                    'name' => $postData['name']
                ]);
            }
        }

        Alert::success('Посты успешно сохранены.');
    }
}
