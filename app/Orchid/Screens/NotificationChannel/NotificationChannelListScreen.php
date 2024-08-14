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
                    Select::make('channel.processor')
                        ->title('Обработчик')
                        ->options([
                            'email'     => 'E-mail',
                            'telegram'  => 'Telegram',
                        ]),
                    Input::make('channel.contact')
                        ->title('Контакт')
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
                    ->render(function ($channel) {
                        if ($channel->processor === 'email') {
                            return  $channel->name . ' <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope-fill" viewBox="0 0 16 16">
							  <path d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414zM0 4.697v7.104l5.803-3.558zM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586zm3.436-.586L16 11.801V4.697z"/>
							</svg>';
                        }
                        return $channel->name . ' <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-send-fill" viewBox="0 0 16 16">
						  <path d="M15.964.686a.5.5 0 0 0-.65-.65L.767 5.855H.766l-.452.18a.5.5 0 0 0-.082.887l.41.26.001.002 4.995 3.178 3.178 4.995.002.002.26.41a.5.5 0 0 0 .886-.083zm-1.833 1.89L6.637 10.07l-.215-.338a.5.5 0 0 0-.154-.154l-.338-.215 7.494-7.494 1.178-.471z"/>
						</svg>';
                    })
                    ->width(200),
                TD::make('contact', 'Контакт'),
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
        if ($request->id) {
            $channel = NotificationChannel::find($request->id);
            $channel->fill($request->channel)->save();
            Alert::success('Канал уведомлений о заказе успешно обновлён');
        }
        else {
            NotificationChannel::create($request->channel);
            Alert::success('Канал уведомлений о заказе успешно добавлен');
        }
    }

    public function deleteNotificationChannel(Request $request):void
    {
        if ($request->id) {
            NotificationChannel::find($request->id)->delete();
            Alert::success('Канал уведомлений о заказе успешно удалён');
        }
    }
}
