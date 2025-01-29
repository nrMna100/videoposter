<?php

namespace App\Orchid\Screens\Post;

use App\Models\Post;
use App\Models\Template;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;

class PostCreateScreen extends Screen
{
    public $template_id;
    public $new_posts;

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [
            'template_id' => request()->query('template_id'),
            'new_posts' => Post::where('is_new', true)->get(),
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return "Создать посты";
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Button::make('Добавить строку')
            ->icon('plus')
            ->method('addStroke'),
            Button::make('Сгенерировать')
            ->method("generate")
            ->icon('arrow-repeat')
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        $template = Template::find($this->template_id);

        if ($template->exists) {
            $templateFields = [];

            foreach ($template->properties as $property) {
                $id = $property->id;
                $templateFields[] = TD::make("post.template.properties.{$property->id}", $property->name)
                    ->render(function () use ($id) {
                        return Input::make("post.template.input.properties.{$id}");
                    });
            }
        }

        return [
            Layout::table('new_posts', $templateFields)
        ];
    }

    public function generate(Request $request): void {
        foreach ($this->new_posts as $new_post) {
           $new_post->update(["is_new" => false]);
        }
    }

    public function addStroke(Request $request): void {
        Post::create([
            'template_id' => $this->template_id
        ]);
    }
}
