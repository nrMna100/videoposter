<?php

namespace App\Orchid\Screens\NotificationChannel;

use App\Models\NotificationChannel;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\Boolean;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;
use ReflectionException;

class NotificationChannelListScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [
            'channels' => NotificationChannel::paginate()
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Каналы уведомлений';
    }

    /**
     * The permissions required to access this screen.
     */
    public function permission(): ?iterable
    {
        return [
            'notification.list.view',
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
                ->modal('addOrEditNotificationChannelModal')
                ->method('addOrEditNotificationChannel'),
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return Layout[]|string[]
     * @throws ReflectionException
     */
    public function layout(): iterable
    {
        return [
            Layout::modal('addOrEditNotificationChannelModal', [
                Layout::rows([
                    Switcher::make('channel.is_available')
                        ->sendTrueOrFalse()
                        ->title('Активность'),
                    Input::make('channel.name')
                        ->title('Название'),
                    Input::make('channel.contact')
                        ->title('ID группы в телеграм')
                ]),
            ])
                ->async('asyncGetNotificationChannel')
                ->title('Информация о канале уведомлений')
                ->applyButton('Сохранить')
                ->withoutCloseButton(),
            Layout::table('channels', [
                TD::make('is_available', 'Активность')
                    ->usingComponent(Boolean::class)
                    ->width('50'),
                TD::make('name', 'Название')
                    ->width(300),
                TD::make('contact', 'ID группы'),
                TD::make('actions', 'Действия')
                    ->render(function ($channel) {
                        $actions[] = ModalToggle::make('Отредактировать')
                            ->modalTitle('Информация о канале уведомлений - ' . $channel->name)
                            ->modal('addOrEditNotificationChannelModal')
                            ->method('addOrEditNotificationChannel')
                            ->icon('pencil')
                            ->asyncParameters([
                                'id' => $channel->id
                            ]);
                        $actions[] = Button::make('Удалить')
                            ->method('deleteNotificationChannel')
                            ->icon('trash')
                            ->parameters([
                                'id' => $channel->id
                            ]);
                        return DropDown::make()
                            ->icon('three-dots-vertical')
                            ->list($actions);
                    })
                    ->width('150px')
                    ->align(TD::ALIGN_RIGHT),
            ])
        ];
    }

    public function asyncGetNotificationChannel(string $id = null): array
    {
        $channel = NotificationChannel::find($id);

        if ($channel) {
            return [
                'channel' => [
                    'is_available'  => $channel->is_available,
                    'name'          => $channel->name,
                    'processor'     => $channel->processor,
                    'contact'       => $channel->contact,
                ],
            ];
        }

        return [];
    }

    public function addOrEditNotificationChannel(Request $request):void
    {
        if ($request->get('id')) {
            $channel = NotificationChannel::find($request->get('id'));
            $channel->fill($request->get('channel'))->save();

            Alert::success('Канал уведомлений о заказе успешно обновлён');
        } else {
            $data = $request->get('channel');
            $data['processor'] = 'telegram';
            NotificationChannel::create($data);

            Alert::success('Канал уведомлений о заказе успешно добавлен');
        }
    }

    public function deleteNotificationChannel(Request $request):void
    {
        if ($request->get('id')) {
            NotificationChannel::find($request->get('id'))->delete();

            Alert::success('Канал уведомлений о заказе успешно удалён');
        }
    }
}
