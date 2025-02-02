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
use Orchid\Screen\Fields\Group;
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
                        $group = [];

                        if ($template->attachments()->first()?->url()) {
                            $tag = '<div class="form-group mb-0">';
                            $tag .= '<a href=' . $template->attachments()->first()?->url() . ' class="btn btn-link icon-link" data-fancybox>';
                            $tag .= '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" class="overflow-visible" viewBox="0 0 16 16" role="img" id="field-prosmotret-2477167270f9f1103949ac23ec2851c6dcea399b" path="file-play" componentname="orchid-icon"><path d="M6 10.117V5.883a.5.5 0 0 1 .757-.429l3.528 2.117a.5.5 0 0 1 0 .858l-3.528 2.117a.5.5 0 0 1-.757-.43z"></path><path d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1"></path></svg>';
                            $tag .= 'Шаблон';
                            $tag .= '</a></div>';

                            $group[] = $tag;
                        }
                        $group[] = Button::make('Удалить')
                            ->class('btn btn-link icon-link justify-content-end')
                            ->icon('trash')
                            ->confirm("Вы уверены, что хотите удалить шаблон «{$template->name}»?")
                            ->method('deleteTemplate', [
                                'id' => $template->id,
                            ]);


                        return Group::make($group);
                    })->width(10)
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
