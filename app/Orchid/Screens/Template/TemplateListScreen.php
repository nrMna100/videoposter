<?php

namespace App\Orchid\Screens\Template;

use App\Models\Template;
use App\Orchid\Filters\TemplateFilter;
use App\Orchid\Layouts\TemplateSelection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\Boolean;
use Orchid\Screen\Fields\Input;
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
     * The permissions required to access this screen.
     */
    public function permission(): ?iterable
    {
        return [
            'template.list.view',
        ];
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
                ->method('addTemplate')
                ->modal('addTemplateModal')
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
            Layout::modal('addTemplateModal', [
                Layout::rows([
                    Input::make('template.name')
                ])
            ])
                ->title('Добавление шаблона'),
            TemplateSelection::class,
            Layout::table('templates', [
                TD::make('name', 'Название')
                    ->render(function ($template) {
                     return Link::make($template->name)
                         ->route('template.edit', $template)
                         ->style("user-select: auto");
                    }),
                TD::make('action', "Действие")
                    ->align(TD::ALIGN_RIGHT)
                    ->render(function ($template) {
                        return Button::make('Удалить')
                            ->icon('trash')
                            ->confirm("Вы уверены, что хотите удалить шаблон «{$template->name}»?")
                            ->method('deleteTemplate', [
                                'id' => $template->id,
                            ]);
                    })
            ])
        ];
    }

    public function addTemplate(Request $request): RedirectResponse
    {
        $template = Template::create($request->get('template'));

        return redirect()->route('template.edit', $template->id);
    }

    public function deleteTemplate(int $id): void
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
