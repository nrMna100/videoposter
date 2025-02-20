<?php

namespace App\Orchid\Screens\Post;

use App\Helpers\MediaHelper;
use App\Models\Media;
use App\Models\Post;
use App\Orchid\Filters\MediaTagFilter;
use App\Orchid\Layouts\Media\MediaFiltersSelection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;

class PostEditMediaScreen extends Screen
{
    public $post;

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(Post $post): iterable
    {
        $photos = Media::filters([MediaTagFilter::class])->where('extension', '!=', 'mp4')->paginate(10);
        $videos = Media::filters([MediaTagFilter::class])->where('extension', 'mp4')->paginate(10);

        return [
            'post' => $post,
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
        return $this->post->name ? "Редактировать медиа для поста «{$this->post->name}»" : "Добавить медиа для поста";
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Button::make( 'Редактировать')
                ->method('editPostMedia')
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
                            return "<input type='radio' name='selected_media' value='{$media->id}'" . ($this->checkPostMediaSelected($media) ? " checked" : "") . ">";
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
                            return "<input type='radio' name='selected_media' value='{$media->id}'" . ($this->checkPostMediaSelected($media) ? " checked" : "") . ">";
                        })
                        ->alignRight()->width(150),
                ])
            ])
        ];
    }


    public function checkPostMediaSelected(Media $media): bool
    {
        return $this->post?->media_id === $media->id;
    }

    public function editPostMedia(Request $request): ?RedirectResponse
    {
        $this->post->update(["media_id" => $request->selected_media]);

        if ($this->post->is_new) {
            return redirect()->route('post.create', $this->post->template->id);
        } else {
            return redirect()->route('post.edit', $this->post->id);
        }
    }
}
