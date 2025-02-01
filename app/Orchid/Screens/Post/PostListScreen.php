<?php

namespace App\Orchid\Screens\Post;

use App\Helpers\TelegramHelper;
use App\Models\Post;
use App\Models\Template;
use App\Orchid\Filters\PostFilter;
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
        return [
            'created_posts' => Post::where('is_new', false)
                ->filters([PostFilter::class])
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
                    Relation::make('template')
                        ->fromModel(Template::class, 'name')
                        ->title('Выберите шаблон')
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
                TD::make('action', "Действие")
                    ->align(TD::ALIGN_RIGHT)
                    ->render(function ($post) {
                        $buttons = [];
                        if (
                            Storage::disk('public')->exists("/post/{$post->id}/render.png") ||
                            Storage::disk('public')->exists("/post/{$post->id}/render.mp4")
                        ) {
                            $host = app()->env === 'local' ? 'http://localhost:8000' : 'https://videoposter.dk.agency';
                            if (Storage::disk('public')->exists("/post/{$post->id}/render.png")) {
                                $link = $host . '/storage/post/' . $post->id . '/render.png';
                                $type = 'photo';
                            } else {
                                $link = $host . '/storage/post/' . $post->id . '/render.mp4';
                                $type = 'video';
                            }

                            $tag = '<div class="form-group mb-0">';
                            $tag .= '<a href=' . $link . ' class="btn btn-link icon-link" data-fancybox>';
                            $tag .= '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" class="overflow-visible" viewBox="0 0 16 16" role="img" id="field-prosmotret-2477167270f9f1103949ac23ec2851c6dcea399b" path="file-play" componentname="orchid-icon"><path d="M6 10.117V5.883a.5.5 0 0 1 .757-.429l3.528 2.117a.5.5 0 0 1 0 .858l-3.528 2.117a.5.5 0 0 1-.757-.43z"></path><path d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1"></path></svg>';
                            $tag .= 'Просмотреть';
                            $tag .= '</a></div>';

                            $buttons[] = $tag;

                            $buttons[] = Button::make('Отправить')
                                ->icon('send')
                                ->confirm("Вы уверены, что хотите оправить пост «{$post->name}» в Telegram?")
                                ->method('sendPostToTelegram', [
                                    'type' => $type,
                                    'url' => $link,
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

    public function sendPostToTelegram(string $type, string $url):void
    {
        $tg_helper = new TelegramHelper();
        $type === 'photo' ? $tg_helper->sendPhoto($url) : $tg_helper->sendVideo($url);

        Alert::success('Пост успешно опубликован');
    }
}
