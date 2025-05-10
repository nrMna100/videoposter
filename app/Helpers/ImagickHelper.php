<?php

	namespace App\Helpers;

	use App\Models\Country;
    use App\Models\Post;
    use App\Models\Product;
    use Carbon\Carbon;
    use Illuminate\Support\Facades\Storage;
    use Imagick;
    use ImagickDraw;
    use ImagickDrawException;
    use ImagickException;
    use ImagickPixel;
    use ImagickPixelException;
    use Orchid\Attachment\Models\Attachment;

    class ImagickHelper
	{
        public Post $post;

        public function __construct(Post $post)
        {
            $this->post = $post;
        }

        /**
         * @throws ImagickDrawException
         * @throws ImagickPixelException
         * @throws ImagickException
         */
        public function generatePost():void
        {
            $files = Storage::disk('public')->allFiles("post/{$this->post->id}/");
            Storage::disk('public')->delete($files);

            $media = $this->post->media()->first();
            $template = $this->post->template()->first();
            $width = $template->width ?? 1080;
            $height = $template->height ?? 1920;

            $render = new Imagick();
            $render->setCompression(1);
            $render->newImage($width, $height, new ImagickPixel('transparent'));
            $render->setImageFormat('png');
            $render->setAntiAlias(true);



            foreach ($template->properties()->orderBy('order')->get() as $key => $property) {
                // выводим картинку
                if ($media->extension !== 'mp4' && $template->media_index === $key) {
                    // Добавляем фон
                    $x1 = $template->media_x1 ?? 0;
                    $x2 = $template->media_x2 ?? $width ?? 0;
                    $y1 = $template->media_y1 ?? 0;
                    $y2 = $template->media_y2 ?? $height ?? 0;
                    $gravity = $template->media_gravity ?? 1;

                    $render_bg = new Imagick(Storage::disk('public')->path($media->physicalPath()));
                    $render_bg->setGravity($gravity);
                    $render_bg->scaleImage($x2 - $x1, $y2 - $y1);
                    $render->compositeImage(
                        $render_bg,
                        Imagick::COMPOSITE_OVER,
                        $x1,
                        $y1
                    );
                }

                if ($property->type === 'image') {
                    $image = $property->attachments()->first();
                    if ($image) {
                        $layer = new Imagick(Storage::disk('public')->path($image->physicalPath()));
                        // Поворот
                        if ($property->data()->first()?->rotation) {
                            $layer->rotateImage(new ImagickPixel('transparent'), $property->data()->first()?->rotation);
                        }
                        // Позиционирование
                        $x1 = $property->position()->first()?->x1 ?? 0;
                        $x2 = $property->position()->first()?->x2 ?? 1;
                        $y1 = $property->position()->first()?->y1 ?? 0;
                        $y2 = $property->position()->first()?->y2 ?? 1;
                        $columns = $x2 > $x1 ? $x2 - $x1 : 1;
                        $rows = $y2 > $y1 ? $y2 - $y1 : 1;
                        $gravity = $property->position()->first()?->gravity ?? 1;
                        $layer->setGravity($gravity);
                        $layer->scaleImage($columns, $rows);
                        $render->compositeImage(
                            $layer,
                            Imagick::COMPOSITE_OVER,
                            $x1,
                            $y1
                        );
                    }
                }
                if ($property->type === 'rectangle') {
                    $layer = new ImagickDraw();
                    // Цвет обводки
                    if ($property->color()->first()?->bg_color) {
                        $layer->setStrokeColor(new ImagickPixel($property->color()->first()?->bg_color));
                    } else {
                        $layer->setStrokeColor(new ImagickPixel('transparent'));
                    }
                    // Толщина обводки
                    if ($property->data()->first()?->border_width) {
                        $layer->setStrokeWidth($property->data()->first()?->border_width);
                    } else {
                        $layer->setStrokeWidth(0);
                    }
                    // Прозрачность обводки
                    if ($property->color()->first()?->border_transparency) {
                        $layer->setStrokeOpacity($property->color()->first()?->border_transparency / 100);
                    } else {
                        $layer->setStrokeOpacity(0);
                    }
                    // Цвет фона
                    $layer->setFillColor(new ImagickPixel($property->color()->first()?->bg_color));
                    // Прозрачность фона
                    if ($property->color()->first()?->bg_transparency) {
                        $layer->setFillOpacity($property->color()->first()?->bg_transparency / 100);
                    } else {
                        $layer->setFillOpacity(1);
                    }
                    // Точка отсчёта координат
                    $layer->setGravity($property->position()->first()?->gravity);
                    // Поворот
                    if ($property->data()->first()?->rotation) {
                        $layer->rotate($property->data()->first()?->rotation);
                    }
                    // Координаты
                    $x1 = $property->position()->first()?->x1;
                    $y1 = $property->position()->first()?->y1;
                    $x2 = $property->position()->first()?->x2;
                    $y2 = $property->position()->first()?->y2;
                    $rx = $property->data()->first()?->rx;
                    $ry = $property->data()->first()?->rx;
                    ($rx && $ry)
                        ? $layer->roundRectangle($x1, $y1, $x2, $y2, $rx, $ry)
                        : $layer->rectangle($x1, $y1, $x2, $y2);

                    $render->drawImage($layer);
                }
                if ($property->type === 'text') {
                    if ($property->text()->where('post_id', $this->post->id)->first()?->text) {
                        $font = $property->font()->first();
                        $font?->load('attachments');
                        $layer = new ImagickDraw();
                        $layer->setFillColor(new ImagickPixel($property->color()->first()?->font_color));
                        $layer->setFillOpacity($property->color()->first()?->font_transparency / 100);
                        if ($font && $font->attachments()->first()) {
                            $layer->setFont(Storage::path($font->attachments()->first()->physicalPath()));
                        } else {
                            $layer->setFont(storage_path('app/public/fonts/Rubik-Bold.ttf'));
                        }
                        $layer->setFontSize($property->data()->first()?->font_size);
                        $layer->setGravity($property->position()->first()?->gravity);

                        $angle = $property->data()->first()?->rotation ?? 0;
                        $render->annotateImage(
                            $layer,
                            $property->position()->first()?->x1,
                            $property->position()->first()?->y1,
                            $angle,
                            $property->text()->where('post_id', $this->post->id)->first()?->text
                        );
                    }
                }
            }

            $time = Carbon::now()->getTimestamp();
            Storage::disk('public')->put("post/{$this->post->id}/{$time}.png", $render);
            $this->post->render_path = "post/{$this->post->id}/{$time}.png";
            $this->post->render_type = 'image';
            $this->post->save();

            if ($media->extension === 'mp4') {
                $ffmpeg_helper = new FfmpegHelper();
                $ffmpeg_helper->generatePost(
                    $this->post,
                    'media/'.$media->original_name,
                    $this->post->render_path,
                    "/post/{$this->post->id}/{$time}.mp4",
                    $width,
                    $height,
                    $template->kilo_bitrate
                );
            }
        }
	}
