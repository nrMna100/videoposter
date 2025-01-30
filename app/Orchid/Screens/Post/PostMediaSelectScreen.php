<?php

namespace App\Orchid\Screens\Post;

use App\Helpers\MediaHelper;
use App\Models\Media;
use App\Models\Post;
use App\Orchid\Filters\MediaTagFilter;
use App\Orchid\Layouts\Media\MediaFiltersSelection;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;

class PostMediaSelectScreen extends Screen
{
    public $template_id;
    public $post_id;
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        $photos = Media::filters([MediaTagFilter::class])->where('extension', '!=', 'mp4')->get();
        $videos = Media::filters([MediaTagFilter::class])->where('extension', 'mp4')->get();

        return [
            'template_id' => request()->query('template_id'),
            'post_id' => request()->query('post_id'),
            'photos' => $photos,
            'videos' => $videos,
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return  $this->post_id ? 'Изменить медиа для поста' : 'Выбрать медиа для поста';
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Button::make($this->post_id ? 'Редактировать' : 'Создать')
                ->method('create')
                ->icon('box-arrow-in-up')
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
            MediaFiltersSelection::class,
            Layout::tabs([
                'Видео' => Layout::table('videos', [
                    TD::make('name', 'Превью')
                        ->render(function ($media) {
                            $preview = "<a href='{$media->url()}' data-fancybox>";
                            $preview .= "<video src='{$media->url()}' style='max-height: 100px' class='img-fluid'></video>";
                            $preview .= "</a>";

                            return $preview;
                        })->width(200),
                    TD::make('name', 'Название')
                        ->render(function ($media) {
                            return $media->name;
                        }),
                    TD::make('', 'Теги')
                        ->render(function ($media) {
                            $tags = '';
                            if ($media->tags()->count()) {
                                foreach ($media->tags()->get() as $tag) {
                                    $tags .= "<span class='badge me-2' style='background-color: gray'>{$tag->name}</span>";
                                }
                            }

                            return $tags;
                        })->alignRight()->width(200),
                    TD::make('size', 'Размер')
                        ->render(function ($media) {
                            return MediaHelper::formatSizeUnits($media->size);
                        })
                        ->alignRight()->width(150),
                    TD::make('select', 'Выбрать')
                        ->render(function ($media) {
                            return "<input type='radio' name='selected_media' value='{$media->id}'" . ($this->mediaIsSelected($media) ? " checked" : "") . ">";
                        })
                        ->alignRight()->width(150),
                ]),
                'Фото' => Layout::table('photos', [
                    TD::make('name', 'Превью')
                        ->render(function ($media) {
                            $preview = "<a href='{$media->url()}' data-fancybox>";
                            $preview .= "<img src='{$media->url()}' style='max-height: 100px' class='img-fluid' alt='{$media->name}'/>";
                            $preview .= "</a>";

                            return $preview;
                        })->width(200),
                    TD::make('name', 'Название')
                        ->render(function ($media) {
                            return $media->name;
                        }),
                    TD::make('', 'Теги')
                        ->render(function ($media) {
                            $tags = '';
                            if ($media->tags()->count()) {
                                foreach ($media->tags()->get() as $tag) {
                                    $tags .= "<span class='badge me-2' style='background-color: gray'>{$tag->name}</span>";
                                }
                            }
                            return $tags;
                        })->alignRight()->width(200),
                    TD::make('size', 'Размер')
                        ->render(function ($media) {
                            return MediaHelper::formatSizeUnits($media->size);
                        })->alignRight()->width(150),
                    TD::make('select', 'Выбрать')
                        ->render(function ($media) {
                            return "<input type='radio' name='selected_media' value='{$media->id}'" . ($this->mediaIsSelected($media) ? " checked" : "") . ">";
                        })
                        ->alignRight()->width(150),
                ])
            ])
        ];
    }

    public function mediaIsSelected(Media $media) {
        if ($this->post_id && $media->id === Post::find($this->post_id)->media_id) {
            return true;
        }
    }

    public function create(Request $request)
    {
        if (is_null($request->input('selected_media'))) {
            Alert::error('Не выбрано ни одного медиа');
        } else {
            if ($this->post_id) {
                Post::find($this->post_id)->update(["media_id" => $request->selected_media]);
            } else {
                Post::create([
                    "media_id" => $request->selected_media,
                    "template_id" => $this->template_id
                ]);
            }

            return redirect()->route('platform.posts.create', ['template_id' => $this->template_id]);
        }
    }
}
