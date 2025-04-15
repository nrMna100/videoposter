<?php

namespace App\Orchid\Screens\Post;

use App\Helpers\TelegramHelper;
use App\Models\Post;
use App\Models\Role;
use App\Models\RoleTemplate;
use App\Models\Template;
use App\Orchid\Filters\PostFilter;
use App\Orchid\Filters\PostTemplateFilter;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Orchid\Layouts\PostSelection;
use Illuminate\Support\Facades\Storage;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;

class PostListScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        $available_templates = [];
        foreach (auth()->user()->getRoles() as $role) {
            $tmps = Role::find($role->id)
                ->templates()
                ->pluck('template_id')
                ->toArray();

            $available_templates = array_merge($available_templates, $tmps);
        }

        return [
            'created_posts' => Post::where('is_new', false)
                ->whereIn('template_id', $available_templates)
                ->filters([PostFilter::class, PostTemplateFilter::class])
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
        return 'Список постов';
    }

    /**
     * The permissions required to access this screen.
     */
    public function permission(): ?iterable
    {
        return [
            'post.list.view',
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
                ->modal('modal')
                ->icon('plus-square')
                ->method('createPost'),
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
            Layout::modal('modal', [
                Layout::rows([
                    Select::make('template')
                        ->options($this->getAvailableTemplates())
                        ->title('Шаблон')
                        ->required(),
                ])
            ])
                ->title('Выбор шаблона для поста')
                ->applyButton('Перейти на страницу создания')
                ->withoutCloseButton(),
            PostSelection::class,
            Layout::table('created_posts', [
                TD::make('name', 'Название')
                    ->render(function ($post) {
                        return Link::make($post->name)
                            ->route('post.edit', $post)
                            ->style("user-select: auto");
                    }),
                TD::make('name', 'Шаблон')
                    ->render(function ($post) {
                        return $post->template()->first()?->name;
                    })->alignRight(),
                TD::make('name', 'Создан')
                    ->render(function ($post) {
                        return $post->created_at->format('d.m.Y');
                    })
                    ->alignRight()
                    ->width(120),
                TD::make('action', "Действие")
                    ->align(TD::ALIGN_RIGHT)
                    ->render(function ($post) {
                        $buttons = [];
                        if ($post->renderUrl()) {
                            $tag = '<div class="form-group mb-0">';
                            $tag .= '<a href=' . $post->renderUrl() . ' class="btn btn-link icon-link" data-fancybox>';
                            $tag .= '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" class="overflow-visible" viewBox="0 0 16 16" role="img" id="field-prosmotret-2477167270f9f1103949ac23ec2851c6dcea399b" path="file-play" componentname="orchid-icon"><path d="M6 10.117V5.883a.5.5 0 0 1 .757-.429l3.528 2.117a.5.5 0 0 1 0 .858l-3.528 2.117a.5.5 0 0 1-.757-.43z"></path><path d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1"></path></svg>';
                            $tag .= 'Посмотреть';
                            $tag .= '</a></div>';

                            $buttons[] = $tag;

                            $buttons[] = Button::make('Отправить')
                                ->icon('send')
                                ->confirm("Вы уверены, что хотите оправить пост «{$post->name}» в Telegram?")
                                ->method('sendPostToTelegram', [
                                    'channel' => $post->template()->first()?->notificationChannel()->first()?->contact,
                                    'type' => $post->render_type,
                                    'url' => $post->renderUrl(),
                                ]);
                        }

                        $buttons[] = Button::make('Удалить')
                            ->class('btn btn-link icon-link justify-content-end')
                            ->icon('trash')
                            ->confirm("Вы уверены, что хотите удалить пост «{$post->name}»?")
                            ->method('deleteRecord', [
                                'id' => $post->id,
                            ]);

                        return Group::make($buttons);
                    })
                    ->alignRight()
                    ->width(10)
        ])];
    }

    public function createPost(Request $request): RedirectResponse
    {
        return redirect()->route('post.create', $request->get('template'));
    }

    public function deleteRecord(int $id): void
    {
        $post = Post::find($id);
        if ($post) {
            $post->delete();
            Alert::success("Пост «{$post->name}» был успешно удален.");
        } else {
            Alert::error("Пост не найден.");
        }
    }

    public function getAvailableTemplates(): array
    {
        $template_ids = [];
        foreach (auth()->user()->getRoles() as $role) {
            $templates_arr = Role::find($role->id)
                ->templates()
                ->pluck('template_id')
                ->toArray();

            if (sizeof($templates_arr) > 0) {
                $template_ids = array_merge($template_ids, $templates_arr);
            }
        }

        $templates = $template_ids
            ? Template::whereIn('id', $template_ids)->select('id', 'name')->get()
            : [];
        $tmps = [];
        foreach ($templates as $template) {
            $tmps[$template->id] = $template->name;
        }

        return $tmps;
    }

    public function sendPostToTelegram(string $type, string $url, string $channel = null):void
    {
        if ($channel) {
            $tg_helper = new TelegramHelper($channel);
            $type === 'image' ? $tg_helper->sendPhoto($url) : $tg_helper->sendVideo($url);

            Alert::success('Пост успешно опубликован');
        } else {
            Alert::error('Ошибка, пост не опубликован, т.к. канал для публикаций не настроен');
        }
    }
}
