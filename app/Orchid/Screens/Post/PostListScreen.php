<?php

namespace App\Orchid\Screens\Post;

use App\Models\Post;
use App\Models\Template;
use App\Orchid\Filters\PostFilter;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Orchid\Layouts\PostSelection;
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
                        return Group::make([
                            Button::make('Просмотреть')
                                ->icon('eye-fill'),
                            Button::make('Отправить')
                                ->icon('telegram')
                                ->confirm("Вы уверены, что хотите оправить пост «{$post->name}» в Telegram?")
                                ->method('sendPostToTelegram', [
                                    'id' => $post->id,
                                ]),
                            Button::make('Удалить')
                                ->icon('trash')
                                ->confirm("Вы уверены, что хотите удалить пост «{$post->name}»?")
                                ->method('deleteRecord', [
                                    'id' => $post->id,
                                ]),
                        ]);
                    })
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
}
