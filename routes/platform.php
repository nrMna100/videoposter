<?php

declare(strict_types=1);

use App\Models\Post;
use App\Models\Template;
use App\Orchid\Screens\Country\CountryListScreen;
use App\Orchid\Screens\Media\MediaListScreen;
use App\Orchid\Screens\NotificationChannel\NotificationChannelListScreen;
use App\Orchid\Screens\PlatformScreen;
use App\Orchid\Screens\Post\PostCreateScreen;
use App\Orchid\Screens\Post\PostEditScreen;
use App\Orchid\Screens\Post\PostListScreen;
use App\Orchid\Screens\PostSelectMediaScreen;
use App\Orchid\Screens\Product\ProductEditScreen;
use App\Orchid\Screens\Product\ProductListScreen;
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
    ->name('platform.main');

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

// Media list
Route::screen('/media/list', MediaListScreen::class)
    ->breadcrumbs(fn(Trail $trail) => $trail
        ->parent('platform.index')
        ->push('Медиафайлы', route('platform.media.list')))
    ->name('platform.media.list');

// Platform > Posts > List
Route::screen('/posts/list', PostListScreen::class)
    ->name('platform.posts.list')
    ->breadcrumbs(fn(Trail $trail) => $trail
        ->parent('platform.index')
        ->push("Посты", route('platform.posts.list')));

// Platform > Posts > Post > Edit
Route::screen('/posts/{post}/edit', PostEditScreen::class)
    ->name('platform.post.edit')
    ->breadcrumbs(fn(Trail $trail, Post $post) => $trail
        ->parent('platform.posts.list')
        ->push($post->name, route('platform.post.edit', $post)));

// Platform > Posts > Create
Route::screen('/posts/create', PostCreateScreen::class)
    ->name('platform.posts.create')
    ->breadcrumbs(function (Trail $trail) {
        $templateId = request()->query('template_id');
        $url = route('platform.posts.create');
        if ($templateId) {
            $url .= '?template_id=' . $templateId;
        }

        return $trail
            ->parent('platform.posts.list')
            ->push('Создать посты', $url);
    });

// Platform > Posts > Create > Select media
Route::screen('/posts/create/select-media', PostSelectMediaScreen::class)
    ->name('platform.posts.create.select_media')
    ->breadcrumbs(function (Trail $trail) {
        $templateId = request()->query('template_id');
        $currentUrl = route('platform.posts.create.select_media');
        if ($templateId) {
            $currentUrl .= '?template_id=' . $templateId;
        }

        return $trail
            ->parent('platform.posts.create')
            ->push('Выбрать медиа для поста', $currentUrl);
    });

// Platform > Templates > List
Route::screen('/templates/list', TemplateListScreen::class)
    ->name('platform.templates.list')
    ->breadcrumbs(fn(Trail $trail) => $trail
        ->parent('platform.index')
        ->push("Шаблоны", route('platform.templates.list')));

// Platform > Templates > Template
Route::screen('/templates/{template}/edit', TemplateEditScreen::class)
    ->name('platform.template.edit')
    ->breadcrumbs(fn(Trail $trail, Template $template) => $trail
        ->parent('platform.templates.list')
        ->push($template->name, route('platform.template.edit', $template)));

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
