<?php

namespace App\Orchid\Screens\Media;

use App\Models\Media;
use App\Models\MediaTag;
use App\Models\Tag;
use App\Orchid\Filters\MediaTagFilter;
use App\Orchid\Layouts\Media\MediaFiltersSelection;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;

class MediaListScreen extends Screen
{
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
        return 'Медиабиблиотека';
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
                ->method('addMedia')
                ->modal('addMediaModal')
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return Layout[]|string[]
     * @throws BindingResolutionException
     */
    public function layout(): iterable
    {
        return [
            Layout::modal('addMediaModal', [
                Layout::rows([
                    Input::make('media')
                        ->accept('.jpg, .jpeg, .png, .webp, .mp4')
                        ->help('Поддерживаемые форматы: jpg, jpeg, png, webp, mp4')
                        ->multiple()
                        ->type('file')
                        ->required(),
                ])
            ])
                ->title('Добавление медиафайлов'),
            Layout::modal('editMediaModal', [
                Layout::rows([
                    Input::make('name')
                        ->title('Название')
                        ->required(),
                    Matrix::make('tags')
                        ->columns(['Тег' => 'tag'])
                        ->fields([
                            'tag' => Relation::make('tag')
                                ->allowAdd()
                                ->fromModel(Tag::class, 'name', 'id'),
                        ])
                        ->title('Теги')
                ])
            ])
                ->async('asyncGetMedia')
                ->title('Добавление медиафайлов'),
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
                            return $this->formatSizeUnits($media->size);
                        })->alignRight()->width(150),
                    TD::make('', 'Действия')
                        ->render(function ($media) {
                            return Group::make([
                                ModalToggle::make('')
                                    ->asyncParameters([
                                        'id' => $media->id,
                                    ])
                                    ->icon('pencil')
                                    ->modal('editMediaModal')
                                    ->method('editMedia')
                                    ->parameters([
                                        'id' => $media->id,
                                    ]),
                                Button::make('')
                                    ->icon('trash')
                                    ->method('deleteMedia')
                                    ->parameters([
                                        'id' => $media->id,
                                    ])
                            ]);
                        })->alignRight()->width(110)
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
                            return $this->formatSizeUnits($media->size);
                        })->alignRight()->width(150),
                    TD::make('', 'Действия')
                        ->render(function ($media) {
                            return Group::make([
                                ModalToggle::make('')
                                    ->asyncParameters([
                                        'id' => $media->id,
                                    ])
                                    ->icon('pencil')
                                    ->modal('editMediaModal')
                                    ->method('editMedia')
                                    ->parameters([
                                        'id' => $media->id,
                                    ]),
                                Button::make('')
                                    ->icon('trash')
                                    ->method('deleteMedia')
                                    ->parameters([
                                        'id' => $media->id,
                                    ])
                            ]);
                        })->alignRight()->width(110)
                ])
            ])
        ];
    }

    public function asyncGetMedia(Request $request)
    {
        $media = Media::find($request->get('id'));
        $tags = [];
        if ($media->tags()->count()) {
            foreach ($media->tags()->get() as $tag) {
                $tags[] = [
                    'tag' => $tag->id,
                ];
            }
        }

        return [
            'name' => $media->name,
            'tags' => $tags,
        ];
    }

    public function addMedia(Request $request): void
    {
        if ($request->file('media')) {
            foreach ($request->file('media') as $file) {
                $file_name = Str::slug(explode('.'.$file->getClientOriginalExtension(), $file->getClientOriginalName())[0]);
                Storage::putFileAs('media/', $file, $file_name . '.' . $file->getClientOriginalExtension());

                Media::create([
                    'name' => $file_name,
                    'original_name' => $file_name . '.' . $file->getClientOriginalExtension(),
                    'mime' => $file->getClientMimeType(),
                    'extension' => $file->getClientOriginalExtension(),
                    'size' => $file->getSize(),
                    'path' => 'media/',
                    'hash' => md5_file($file->getRealPath()),
                ]);
            }

            Alert::success('Медиафайлы успешно загружены успешно загружены');
        };
    }

    public function editMedia(Request $request): void
    {
        $media = Media::find($request->get('id'));
        if ($request->get('name')) {
            $media->update(['name' => $request->get('name')]);
        }

        if ($request->get('tags') && is_array($request->get('tags'))) {
            $tags = [];
            foreach ($request->get('tags') as $tag) {
                $tag_model = Tag::findOr($tag['tag'], function () use ($tag) {
                    return Tag::create([
                        'name' => $tag['tag'],
                    ]);
                });
                $tags[] = $tag_model->id;
            }

            $media->tags()->sync($tags);
        } else {
            $media->tags()->sync([]);
        }

        Alert::success('Медиафайл успешно отредактирован');
    }

    public function deleteMedia(Request $request): void
    {
        Media::destroy($request->get('id'));
        MediaTag::where('media_id', $request->get('id'))->delete();

        Alert::success('Медиафайл успешно удалён');
    }

    function formatSizeUnits($bytes)
    {
        if ($bytes >= 1073741824)
        {
            $bytes = number_format($bytes / 1073741824, 2) . ' GB';
        }
        elseif ($bytes >= 1048576)
        {
            $bytes = number_format($bytes / 1048576, 2) . ' MB';
        }
        elseif ($bytes >= 1024)
        {
            $bytes = number_format($bytes / 1024, 2) . ' KB';
        }
        elseif ($bytes > 1)
        {
            $bytes = $bytes . ' bytes';
        }
        elseif ($bytes == 1)
        {
            $bytes = $bytes . ' byte';
        }
        else
        {
            $bytes = '0 bytes';
        }

        return $bytes;
    }
}
