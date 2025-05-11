<?php

namespace App\Orchid\Screens\Template;

use App\Models\Property;
use App\Models\PropertyColor;
use App\Models\PropertyData;
use App\Models\PropertyPosition;
use App\Models\Template;
use App\Orchid\Filters\TemplateFilter;
use App\Orchid\Layouts\TemplateSelection;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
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
                ->modal('addTemplateModal'),
            ModalToggle::make('Импортировать')
                ->icon('cloud-upload')
                ->method('importTemplate')
                ->modal('importTemplateModal'),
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
            Layout::modal('importTemplateModal', [
                Layout::rows([
                    Input::make('template')
                        ->accept('application/json')
                        ->title('JSON файл с данными')
                        ->type('file')
                ])
            ])
                ->title('Импорт шаблона'),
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
                        $template_link = Link::make('Шаблон')
                            ->class('btn btn-link icon-link justify-content-end')
                            ->icon('eye');

                        if ($template->attachments()->first()?->url()) {
                            $template_link
                                ->href($template->attachments()->first()?->url())
                                ->target('_blank');
                        }

                        return DropDown::make('Действия')
                            ->icon('three-dots-vertical')
                            ->list([
                                $template_link,
                                Button::make('Экспортировать')
                                    ->class('btn btn-link icon-link justify-content-end')
                                    ->icon('cloud-download')
                                    ->method('exportTemplate', [
                                        'id' => $template->id,
                                    ])
                                    ->rawClick(),
                                Button::make('Удалить')
                                    ->class('btn btn-link icon-link justify-content-end')
                                    ->icon('trash')
                                    ->confirm("Вы уверены, что хотите удалить шаблон «{$template->name}»?")
                                    ->method('deleteTemplate', [
                                        'id' => $template->id,
                                    ])
                            ]);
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

    /**
     * @throws BindingResolutionException
     */
    public function exportTemplate(int $id): \Illuminate\Http\Response | null
    {
        $template = Template::find($id);
        if ($template) {
            $data = [
                'name' => $template->name,
                'width' => $template->width,
                'height' => $template->height,
                'notification_channel_id' => $template->notification_channel_id,
                'role_id' => $template->role_id,
                'media_x1' => $template->media_x1,
                'media_x2' => $template->media_x2,
                'media_y1' => $template->media_y1,
                'media_y2' => $template->media_y2,
                'media_gravity' => $template->media_gravity,
                'media_index' => $template->media_index,
                'attachment_id' => $template->attachments()->first()?->id ?? null,
                'properties' => []
            ];
            foreach ($template->properties()->get() as $property) {
                $property_data = [
                    'name' => $property->name,
                    'order' => $property->order,
                    'type' => $property->type,
                    'font_id' => $property->font_id,
                    'attachment_id' => $property->type === 'image'
                        ? $property->attachments()->first()?->id
                        : null,
                    'color_data' => [
                        'bg_color' => $property->color()->first()?->bg_color,
                        'bg_transparency' => $property->color()->first()?->bg_transparency,
                        'border_color' => $property->color()->first()?->border_color,
                        'border_transparency' => $property->color()->first()?->border_transparency,
                        'font_color' => $property->color()->first()?->font_color,
                        'font_transparency' => $property->color()->first()?->font_transparency,
                    ],
                    'data' => [
                        'border_width' => $property->data()->first()?->border_width,
                        'font_size' => $property->data()->first()?->font_size,
                        'rx' => $property->data()->first()?->rx,
                        'ry' => $property->data()->first()?->ry,
                        'rotation' => $property->data()->first()?->rotation,
                    ],
                    'position_data' => [
                        'x1' => $property->position()->first()?->x1,
                        'y1' => $property->position()->first()?->y1,
                        'x2' => $property->position()->first()?->x2,
                        'y2' => $property->position()->first()?->y2,
                        'gravity' => $property->position()->first()?->gravity,
                    ]
                ];
                $data['properties'][] = $property_data;
            }

            $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            $fileName = 'template_'.$template->id.'.json';

            Alert::success('Шаблон успешно экспортирован');

            return response()->make(
                $json,
                200,
                [
                    'Content-Type' => 'application/json',
                    'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
                ]
            );
        }

        Alert::error('Шаблон не найден');
        return null;
    }

    public function importTemplate(Request $request): void
    {
        if ($request->hasFile('template')) {
            $data = json_decode(file_get_contents($request->file('template')));

            if ($data) {
                $template = Template::create([
                    'name' => $data->name . ' копия',
                    'width' => $data->width,
                    'height' => $data->height,
                    'notification_channel_id' => $data->notification_channel_id,
                    'role_id' => $data->role_id,
                    'media_x1' => $data->media_x1,
                    'media_x2' => $data->media_x2,
                    'media_y1' => $data->media_y1,
                    'media_y2' => $data->media_y2,
                    'media_gravity' => $data->media_gravity,
                    'media_index' => $data->media_index,
                ]);
                if ($data->attachment_id) {
                    DB::table('attachmentable')
                        ->insert([
                            'attachmentable_type' => 'App\Models\Template',
                            'attachmentable_id' => $template->id,
                            'attachment_id' => $data->attachment_id
                        ]);
                }

                if ($data->properties && is_array($data->properties)) {
                    foreach ($data->properties as $property) {
                        $property_model = Property::create([
                            'template_id' => $template->id,
                            'name' => $property->name,
                            'order' => $property->order,
                            'type' => $property->type,
                            'font_id' => $property->font_id
                        ]);
                        if ($property->attachment_id) {
                            DB::table('attachmentable')
                                ->insert([
                                    'attachmentable_type' => 'App\Models\Property',
                                    'attachmentable_id' => $property_model->id,
                                    'attachment_id' => $property->attachment_id
                                ]);
                        }
                        if ($property->color_data) {
                            PropertyColor::create([
                                'property_id' => $property_model->id,
                                'bg_color' => $property->color_data->bg_color ?? null,
                                'bg_transparency' => $property->color_data->bg_transparency ?? null,
                                'border_color' => $property->color_data->border_color ?? null,
                                'border_transparency' => $property->color_data->border_transparency ?? null,
                                'font_color' => $property->color_data->font_color ?? null,
                                'font_transparency' => $property->color_data->font_transparency ?? null,
                            ]);
                        }
                        if ($property->data) {
                            PropertyData::create([
                                'property_id' => $property_model->id,
                                'border_width' => $property->data->border_width ?? null,
                                'font_size' => $property->data->font_size ?? null,
                                'rx' => $property->data->rx ?? null,
                                'ry' => $property->data->ry ?? null,
                                'rotation' => $property->data->rotation ?? null,
                            ]);
                        }
                        if ($property->position_data) {
                            PropertyPosition::create([
                                'property_id' => $property_model->id,
                                'x1' => $property->position_data->x1 ?? null,
                                'y1' => $property->position_data->y1 ?? null,
                                'x2' => $property->position_data->x2 ?? null,
                                'y2' => $property->position_data->y2 ?? null,
                                'gravity' => $property->position_data->gravity ?? null,
                            ]);
                        }
                    }
                }
            }

            Alert::success('Шаблон успешно импортирован');
        } else {
            Alert::error('Ошибка импорта, проверьте файл с данными');
        }
    }
}
