<?php

declare(strict_types=1);

namespace App\Orchid;

use Orchid\Platform\Dashboard;
use Orchid\Platform\ItemPermission;
use Orchid\Platform\OrchidServiceProvider;
use Orchid\Screen\Actions\Menu;

class PlatformProvider extends OrchidServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @param Dashboard $dashboard
     *
     * @return void
     */
    public function boot(Dashboard $dashboard): void
    {
        parent::boot($dashboard);

        // ...
    }

    /**
     * Register the application menu.
     *
     * @return Menu[]
     */
    public function menu(): array
    {
        return [
            /*
            Menu::make('Get Started')
                ->icon('bs.book')
                ->title('Navigation')
                ->route(config('platform.index')),

            Menu::make('Список стран')
                ->icon('list-columns-reverse')
                ->route('platform.country.list'),

            Menu::make('Список туров')
                ->icon('list-stars')
                ->route('platform.product.list'),

            Menu::make('Список тем')
                ->icon('brush')
                ->route('platform.theme.list'),
            */

            Menu::make('Список медиафайлов')
                ->icon('image')
                ->route('media.list'),

            Menu::make('Список постов')
                ->icon('airplane-fill')
                ->route('post.list'),

            Menu::make('Список шаблонов')
                ->icon('file-post')
                ->route('template.list'),

            Menu::make('Каналы уведомлений')
                ->icon('chat-left-dots')
                ->route('platform.notification.channels')
                ->divider(),

            Menu::make(__('Users'))
                ->icon('bs.people')
                ->route('platform.systems.users')
                ->permission('platform.systems.users')
                ->title(__('Access Controls')),

            Menu::make(__('Roles'))
                ->icon('bs.shield')
                ->route('platform.systems.roles')
                ->permission('platform.systems.roles'),
        ];
    }

    /**
     * Register permissions for the application.
     *
     * @return ItemPermission[]
     */
    public function permissions(): array
    {
        return [
            ItemPermission::group('Доступ к экрану')
                ->addPermission('media.list.view', 'Медиафайлы')
                ->addPermission('post.list.view', 'Посты')
                ->addPermission('template.list.view', 'Шаблоны')
                ->addPermission('notification.list.view', 'Нотификации'),
            ItemPermission::group(__('System'))
                ->addPermission('platform.systems.roles', __('Roles'))
                ->addPermission('platform.systems.users', __('Users')),
        ];
    }
}
