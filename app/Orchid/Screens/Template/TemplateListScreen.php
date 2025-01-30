<?php

namespace App\Orchid\Screens\Template;

use App\Models\Template;
use App\Orchid\Filters\TemplateFilter;
use App\Orchid\Layouts\TemplateSelection;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;

class TemplateListScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [
            'templates' => Template::filters([
                TemplateFilter::class
            ])
                ->defaultSort('updated_at', 'DESC')
                ->paginate(20)
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Список шаблонов';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            TemplateSelection::class,
            Layout::table('templates', [
                TD::make('name', 'Название')
                    ->render(function ($template) {
                     return Link::make($template->name)
                         ->route('platform.template.edit', $template)
                         ->style("user-select: auto");
                    }),
                TD::make('action', "Действие")
                    ->align(TD::ALIGN_RIGHT)
                    ->render(function ($template) {
                        return Button::make('Удалить')
                            ->icon('trash')
                            ->confirm("Вы уверены, что хотите удалить шаблон «{$template->name}»?")
                            ->method('deleteRecord', [
                                'id' => $template->id,
                            ]);
                    })
            ])
        ];
    }

    public function deleteRecord(int $id): void
    {
        $template = Template::find($id);
        if ($template) {
            $template->delete();
            Alert::success("Шаблон «{$template->name}» был успешно удален.");
        } else {
            Alert::error("Шаблон не найден.");
        }
    }
}
