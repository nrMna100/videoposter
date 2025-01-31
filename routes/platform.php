<?php

declare(strict_types=1);

    use App\Models\Post;
    use App\Models\Template;
    use App\Orchid\Screens\Country\CountryListScreen;
    use App\Orchid\Screens\Media\MediaListScreen;
    use App\Orchid\Screens\NotificationChannel\NotificationChannelListScreen;
    use App\Orchid\Screens\PlatformScreen;
    use App\Orchid\Screens\Post\PostCreateScreen;
    use App\Orchid\Screens\Post\PostEditMediaScreen;
    use App\Orchid\Screens\Post\PostEditScreen;
    use App\Orchid\Screens\Post\PostListScreen;
    use App\Orchid\Screens\Post\PostMediaSelectScreen;
    use App\Orchid\Screens\Product\ProductEditScreen;
    use App\Orchid\Screens\Product\ProductListScreen;
    use App\Orchid\Screens\Property\PropertyEditScreen;
    use App\Orchid\Screens\Role\RoleEditScreen;
    use App\Orchid\Screens\Role\RoleListScreen;
    use App\Orchid\Screens\Template\TemplateEditScreen;
    use App\Orchid\Screens\Template\TemplateListScreen;
    use App\Orchid\Screens\Theme\ThemeListScreen;
    use App\Orchid\Screens\User\UserEditScreen;
    use App\Orchid\Screens\User\UserListScreen;
    use App\Orchid\Screens\User\UserProfileScreen;
    use Illuminate\Support\Facades\Route;
    use Tabuna\Breadcrumbs\Trail;

    /*
    |--------------------------------------------------------------------------
    | Dashboard Routes
    |--------------------------------------------------------------------------
    |
    | Here is where you can register web routes for your application. These
    | routes are loaded by the RouteServiceProvider within a group which
    | contains the need "dashboard" middleware group. Now create something great!
    |
    */

    // Main
    Route::screen('/main', PlatformScreen::class)
        ->breadcrumbs(fn(Trail $trail) => $trail
            ->push(' Главная', route('platform.main')))
        ->name('platform.main');

    // Media list
    Route::screen('/media/list', MediaListScreen::class)
        ->breadcrumbs(fn(Trail $trail) => $trail
            ->parent('platform.main')
            ->push('Список медиафайлов', route('media.list')))
        ->name('media.list');

    // Post -> Edit media
    Route::screen('/post/{post}/edit/media', PostEditMediaScreen::class)
        ->breadcrumbs(fn(Trail $trail, $post) => $trail
            ->parent('post.edit', $post)
            ->push('Изменить медиа для поста', route('post.edit.media', $post)))
        ->name('post.edit.media');

    // Post -> Edit
    Route::screen('/post/{post}/edit', PostEditScreen::class)
        ->breadcrumbs(fn(Trail $trail, $post) => $trail
            ->parent('post.list')
            ->push('Редактирование поста', route('post.edit', $post)))
        ->name('post.edit');

    // Post -> Create -> Select media
    Route::screen('/post/{template}/add/media', PostMediaSelectScreen::class)
        ->breadcrumbs(fn(Trail $trail, $template) => $trail
            ->parent('post.create', $template)
            ->push('Выбор медиафайла для поста', route('post.add.media', $template)))
        ->name('post.add.media');

    // Post -> Create
    Route::screen('/post/{template}/create', PostCreateScreen::class)
        ->breadcrumbs(fn (Trail $trail, $template) => $trail
            ->parent('post.list')
            ->push('Добавление постов по шаблону ' . $template->name, route('post.create', $template)))
        ->name('post.create');

    // Post -> List
    Route::screen('/post/list', PostListScreen::class)
        ->breadcrumbs(fn(Trail $trail) => $trail
            ->parent('platform.main')
            ->push('Список постов', route('post.list')))
        ->name('post.list');

    // Property -> Edit
    Route::screen('/property/{property}/edit', PropertyEditScreen::class)
        ->breadcrumbs(fn(Trail $trail, $property) => $trail
            ->push('Редактирование элемента', route('property.edit', $property)))
        ->name('property.edit');

    // Template -> Edit
    Route::screen('/template/{template}/edit', TemplateEditScreen::class)
        ->breadcrumbs(fn(Trail $trail, $template) => $trail
            ->parent('template.list')
            ->push($template->name, route('template.edit', $template)))
        ->name('template.edit');

    // Template -> List
    Route::screen('/template/list', TemplateListScreen::class)
        ->breadcrumbs(fn(Trail $trail) => $trail
            ->parent('platform.main')
            ->push('Список шаблонов', route('template.list')))
        ->name('template.list');






// Country list
Route::screen('/country/list', CountryListScreen::class)
    ->breadcrumbs(fn(Trail $trail) => $trail
        ->parent('platform.index')
        ->push('Список стран', route('platform.country.list')))
    ->name('platform.country.list');

// Product list
Route::screen('/tour/list', ProductListScreen::class)
    ->breadcrumbs(fn(Trail $trail) => $trail
        ->parent('platform.index')
        ->push('Список туров', route('platform.product.list')))
    ->name('platform.product.list');

// Product edit
Route::screen('/tour/{product}/edit', ProductEditScreen::class)
    ->breadcrumbs(fn(Trail $trail, $product) => $trail
        ->parent('platform.product.list')
        ->push('Информация о туре - ' . $product->city_ru . ' (' . $product->country()->first()?->name_ru . ')', route('platform.product.edit', $product->id)))
    ->name('platform.product.edit');

// Theme list
Route::screen('/theme/list', ThemeListScreen::class)
    ->breadcrumbs(fn(Trail $trail) => $trail
        ->parent('platform.index')
        ->push('Список тем', route('platform.theme.list')))
    ->name('platform.theme.list');

// Notification channel list
Route::screen('/notification/channels/list', NotificationChannelListScreen::class)
    ->breadcrumbs(fn(Trail $trail) => $trail
        ->parent('platform.index')
        ->push('Каналы уведомлений', route('platform.notification.channels')))
    ->name('platform.notification.channels');

// Platform > Profile
Route::screen('profile', UserProfileScreen::class)
    ->name('platform.profile')
    ->breadcrumbs(fn(Trail $trail) => $trail
        ->parent('platform.index')
        ->push(__('Profile'), route('platform.profile')));

// Platform > System > Users > User
Route::screen('users/{user}/edit', UserEditScreen::class)
    ->name('platform.systems.users.edit')
    ->breadcrumbs(fn(Trail $trail, $user) => $trail
        ->parent('platform.systems.users')
        ->push($user->name, route('platform.systems.users.edit', $user)));

// Platform > System > Users > Create
Route::screen('users/create', UserEditScreen::class)
    ->name('platform.systems.users.create')
    ->breadcrumbs(fn(Trail $trail) => $trail
        ->parent('platform.systems.users')
        ->push(__('Create'), route('platform.systems.users.create')));

// Platform > System > Users
Route::screen('users', UserListScreen::class)
    ->name('platform.systems.users')
    ->breadcrumbs(fn(Trail $trail) => $trail
        ->parent('platform.index')
        ->push(__('Users'), route('platform.systems.users')));

// Platform > System > Roles > Role
Route::screen('roles/{role}/edit', RoleEditScreen::class)
    ->name('platform.systems.roles.edit')
    ->breadcrumbs(fn(Trail $trail, $role) => $trail
        ->parent('platform.systems.roles')
        ->push($role->name, route('platform.systems.roles.edit', $role)));

// Platform > System > Roles > Create
Route::screen('roles/create', RoleEditScreen::class)
    ->name('platform.systems.roles.create')
    ->breadcrumbs(fn(Trail $trail) => $trail
        ->parent('platform.systems.roles')
        ->push(__('Create'), route('platform.systems.roles.create')));

// Platform > System > Roles
Route::screen('roles', RoleListScreen::class)
    ->name('platform.systems.roles')
    ->breadcrumbs(fn(Trail $trail) => $trail
        ->parent('platform.index')
        ->push(__('Roles'), route('platform.systems.roles')));
