<?php

namespace App\Orchid\Screens\Font;

use App\Models\Font;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;

class FontListScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [
            'fonts' => Font::paginate()
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Список шрифтов';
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
                ->method('addOrEditFont')
                ->modal('AddOrEditFontModal')
                ->modalTitle('Добавление шрифта'),
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::modal('AddOrEditFontModal', [
                Layout::rows([
                    Input::make('font.name')
                        ->title('Название шрифта'),
                    Upload::make('file')
                        ->title('Файл шрифта')
                        ->acceptedFiles('.ttf')
                        ->help('Разрешённый формат: TTF')
                ])
            ])
                ->async('asyncGetFont')
                ->title('Редактирование шрифта'),
            Layout::table('fonts', [
                TD::make('name', 'Название')->render(
                    fn ($font) => ModalToggle::make($font->name)
                        ->modal('AddOrEditFontModal')
                        ->parameters([
                            'id' => $font->id,
                        ])
                ),
                TD::make('file', 'Файл')->render(function ($font) {
                    $file = $font->attachments()->first();

                    return $file->url();
                })
            ])
        ];
    }

    public function asyncGetFont(Request $request): array
    {
        $font = Font::find($request->get('id'));
        if ($font) {
            $font->load('attachments');

            return [
                'font' => ['name' => $font->name],
                'file' => $font->attachments->first()?->id,
            ];
        } else {
            return [];
        }
    }

    public function addOrEditFont(Request $request): void
    {
        $font = $request->get('id')
            ? Font::find($request->get('id'))
            : new Font();
        $font->fill($request->get('font'))->save();

        $font->attachments()->syncWithoutDetaching(
            $request->input('file', [])
        );

        Alert::success('Шрифт успешно обновлён');
    }
}
