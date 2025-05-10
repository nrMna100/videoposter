<?php

namespace App\Orchid\Screens\Template;

use App\Models\NotificationChannel;
use App\Models\Property;
use App\Models\Template;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\Request;
use Orchid\Platform\Models\Role;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;

class TemplateEditScreen extends Screen
{
    public $template;

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(Template $template): iterable
    {
        $template->load('attachments');

        return [
            'template' => $template,
            'roles' => $template->roles()->get(),
            'properties' => $template->properties()->sorted()->get()
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return "Редактировать шаблон «{$this->template->name}»";
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Добавить элемент')
                ->icon('plus-square')
                ->method('addProperty')
                ->modal('addPropertyModal'),
            Button::make('Сохранить')
                ->icon('save')
                ->method('saveTemplate'),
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
            Layout::modal('addPropertyModal', [
                Layout::rows([
                    Input::make('property.name')
                        ->title('Название'),
                    Select::make('property.type')
                        ->options([
                            'image' => 'Картинка',
                            //'circle' => 'Круг',
                            'rectangle' => 'Прямоугольник',
                            'text' => 'Текст',
                        ])
                        ->title('Тип'),
                ])
            ])
                ->applyButton('Добавить')
                ->title('Добавление элемента'),
            Layout::split([
                Layout::rows([
                    Input::make('template.name')
                        ->type('text')
                        ->required()
                        ->title('Название'),
                    Input::make('template.width')
                        ->min(0)
                        ->type('number')
                        ->title('Ширина'),
                    Input::make('template.height')
                        ->min(0)
                        ->type('number')
                        ->title('Высота'),
                    Group::make([
                        Input::make('template.media_x1')
                            ->min(0)
                            ->title('X1 координата')
                            ->type('number'),
                        Input::make('template.media_y1')
                            ->min(0)
                            ->title('Y1 координата')
                            ->type('number'),
                    ]),
                    Group::make([
                        Input::make('template.media_x2')
                            ->min(0)
                            ->title('X2 координата')
                            ->type('number'),
                        Input::make('template.media_y2')
                            ->min(0)
                            ->title('Y2 координата')
                            ->type('number'),
                    ]),
                    Group::make([
                        Select::make('template.media_gravity')
                            ->options([
                                1 => 'Верх лево',
                                2 => 'Верх центр',
                                3 => 'Верх право',
                                4 => 'Лево центр',
                                5 => 'Центр',
                                6 => 'Право центр',
                                7 => 'Низ лево',
                                8 => 'Низ центр',
                                9 => 'Низ право'
                            ])
                            ->title('Нулевая точка координат'),
                        Input::make('template.media_index')
                            ->min(0)
                            ->title('Позиция слоя')
                            ->type('number'),
                    ]),
                    Input::make('template.kilo_bitrate')
                        ->max(20000)
                        ->min(0)
                        ->title('Bitrate видео')
                        ->type('number'),
                    Relation::make('roles')
                        ->fromModel(Role::class, 'name', 'id')
                        ->multiple()
                        ->title('Доступ'),
                    Relation::make('template.notification_channel_id')
                        ->allowEmpty()
                        ->fromModel(NotificationChannel::class, 'name', 'id')
                        ->title('Канал уведомлений'),
                    Upload::make('template.attachments')
                        ->title('Превью')
                ]),
                Layout::sortable('properties', [
                    Sight::make('name')->render(fn($property) =>
                        Link::make($property->name)
                            ->icon('box-arrow-in-right')
                            ->route('property.edit', $property)
                            ->style('text-decoration: none'),
                        ),
                    Sight::make('type')->render(fn($property) =>
                        match ($property->type) {
                            'image' => 'Картинка',
                            'circle' => 'Круг',
                            'rectangle' => 'Прямоугольник',
                            'text' => 'Текст',
                        }
                    ),
                    Sight::make('id')->render(fn($property) =>
                        Button::make('Удалить')
                            ->icon('trash')
                            ->method('deleteProperty')
                            ->parameters([
                                'id' => $property->id,
                            ])->style('text-decoration: none'),
                    )
                ])
            ])->ratio('30/70'),
        ];
    }

    public function addProperty(Request $request):void
    {
        $property = new Property();
        $property->fill($request->get('property'));
        $property->template_id = $this->template->id;
        $property->save();

        Alert::success('Элемент успешно добавлен');
    }

    public function deleteProperty(Request $request):void
    {
        Property::find($request->get('id'))->delete();

        Alert::success('Элемент успешно удалён');
    }

    public function saveTemplate(Template $template, Request $request): void
    {
        if ($request->get('roles') && is_array($request->get('roles'))) {
            $roles = [];
            foreach ($request->get('roles') as $role) {
                $roles[] = $role;
            }

            $template->roles()->sync($roles);
        } else {
            $template->roles()->sync([]);
        }

        $template->fill($request->get('template'))->save();

        $template->attachments()->syncWithoutDetaching(
            $request->input('template.attachments', [])
        );

        Alert::success('Шаблон успешно обновлён');
    }
}
