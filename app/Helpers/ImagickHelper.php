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
         * Create post image
         *
         * @param string $type = image, video
         * @return void
         * @throws ImagickException
         */
        public function createPost(string $type):void
        {
            $files = Storage::allFiles("posts/{$type}/{$this->product->id}/{$this->attachment->id}/");
            Storage::delete($files);

            foreach (['kz', 'ru'] as $lang) {
                // Создаём сцену
                $img = new Imagick();
                $img->setCompression(1);
                $img->newImage(540, 960, new ImagickPixel('transparent'));
                $img->setImageFormat('png');
                $img->setAntiAlias(true);

                if ($type === 'image') {
                    // Добавляем фон
                    $bg = new Imagick(storage_path('app/public/' . $this->attachment->path . $this->attachment->name . '.' . $this->attachment->extension));
                    $bg->scaleImage(540, 960);
                    $img->compositeImage($bg, Imagick::COMPOSITE_OVER, 0, 0);
                }

                $theme = $this->product->theme()->first();

                // Добавляем страну
                $country = new ImagickDraw();
                $country->setFillColor(new ImagickPixel($theme->title_color));
                $country->setFont(storage_path('app/public/fonts/Rubik-Bold.ttf'));
                $country->setFontSize(60);
                $country->setGravity(Imagick::GRAVITY_CENTER );
                $img->annotateImage($country, 0, -300, 0, mb_strtoupper($this->product->country()->first()?->{'name_'.$lang}));

                if ($this->product->theme()->first()?->template === 1) {
                    // Добавляем подпись
                    if ($this->product->{'description_'.$lang}) {
                        $description = new ImagickDraw();
                        $description->setFillColor(new ImagickPixel($theme->description_color));
                        $description->setFont(storage_path('app/public/fonts/Rubik-Bold.ttf'));
                        $description->setFontSize(16);
                        $description->setGravity(Imagick::GRAVITY_CENTER);
                        $img->annotateImage($description, 0, -230 , 0, $this->product->{'description_'.$lang});
                    }

                    // Добавляем города
                    if ($this->product->cities()) {
                        foreach ($this->product->cities()->get() as $key => $city) {
                            // Добавляем фон
                            $city_bg = new ImagickDraw();
                            $city_bg->setStrokeOpacity(0);
                            $city_bg->setFillColor(new ImagickPixel('#FFFFFF'));
                            $city_bg->roundRectangle(90, 500 + ($key * 140), 450, 618 + ($key * 140), 10, 10);;
                            $img->drawImage($city_bg);

                            // Добавляем флаг страны
                            $country= $this->product->country()->first();
                            if ($country) {
                                $country->load('attachment');

                                if ($country->attachment()->first()) {
                                    $flag = new Imagick(storage_path('app/public/' . $country->attachment()->first()->path . $country->attachment()->first()->name . '.' . $country->attachment()->first()->extension));
                                    $flag->rotateImage('#00000000', -90);
                                    $flag->scaleImage(40, 100, true);
                                    $img->compositeImage($flag, Imagick::COMPOSITE_OVER, 101, $key === 0 ? 510 : 650);
                                }
                            }


                            // Добавляем фон названия города
                            $departure_background = $theme->departure_background_transparency != 100
                                ? $theme->departure_background . $theme->departure_background_transparency
                                : $theme->departure_background;

                            $city_name_bg = new ImagickDraw();
                            $city_name_bg->setStrokeOpacity(0);
                            $city_name_bg->setFillColor(new ImagickPixel($departure_background));
                            $city_name_bg->roundRectangle(150, 510 + ($key * 140), 390, 540 + ($key * 140), 6, 6);;
                            $img->drawImage($city_name_bg);

                            // Добавляем название города
                            $city_name = new ImagickDraw();
                            $city_name->setFillColor(new ImagickPixel($theme->departure_color));
                            $city_name->setFont(storage_path('app/public/fonts/Rubik-Bold.ttf'));
                            $city_name->setFontSize(20);
                            $city_name->setGravity(Imagick::GRAVITY_CENTER);
                            $img->annotateImage($city_name, 0, 46 + ($key * 140), 0, 'Вылет из ' . $city->{'name_'.$lang});

                            // Добавляем фон даты
                            $date_background = $theme->date_background_transparency != 100
                                ? $theme->date_background . $theme->date_background_transparency
                                : $theme->date_background;

                            $city_date_bg = new ImagickDraw();
                            $city_date_bg->setStrokeOpacity(0);
                            $city_date_bg->setFillColor(new ImagickPixel($date_background));
                            $city_date_bg->roundRectangle(150, 550 + ($key * 140), 390, 580 + ($key * 140), 6, 6);;
                            $img->drawImage($city_date_bg);

                            // Добавляем дату
                            $city_date = new ImagickDraw();
                            $city_date->setFillColor(new ImagickPixel($theme->date_color));
                            $city_date->setFont(storage_path('app/public/fonts/Rubik-SemiBold.ttf'));
                            $city_date->setFontSize(16);
                            $city_date->setGravity(Imagick::GRAVITY_CENTER);
                            $img->annotateImage($city_date, 0, 86 + ($key * 140), 0, Carbon::parse($city->date)->format('d.m') . ' на ' . $city->night_count . ' ночей');

                            // Добавляем фон цены
                            $price_background = $theme->price_background_transparency != 100
                                ? $theme->price_background . $theme->price_background_transparency
                                : $theme->price_background;

                            $city_price_bg = new ImagickDraw();
                            $city_price_bg->setStrokeOpacity(0);
                            $city_price_bg->setFillColor(new ImagickPixel($price_background));
                            $city_price_bg->roundRectangle(150, 584 + ($key * 140), 390, 614 + ($key * 140), 6, 6);;
                            $img->drawImage($city_price_bg);

                            // Добавляем цену
                            $city_cost = new ImagickDraw();
                            $city_cost->setFillColor(new ImagickPixel($theme->date_color));
                            $city_cost->setFont(storage_path('app/public/fonts/Rubik-SemiBold.ttf'));
                            $city_cost->setFontSize(16);
                            $city_cost->setGravity(Imagick::GRAVITY_CENTER);
                            $img->annotateImage($city_cost, 0, 120 + ($key * 140), 0, 'от ' . number_format($city->cost, 0, '', ' ') . ' ₸');
                        }
                    }

                }
                elseif ($this->product->theme()->first()?->template === 2) {
                    // Добавляем фон города отправления
                    $departure_background = $theme->departure_background_transparency != 100
                        ? $theme->departure_background . $theme->departure_background_transparency
                        : $theme->departure_background;

                    $city_name_bg = new ImagickDraw();
                    $city_name_bg->setStrokeOpacity(0);
                    $city_name_bg->setFillColor(new ImagickPixel($departure_background));
                    $city_name_bg->roundRectangle(150, 240, 390, 270, 15, 15);
                    $img->drawImage($city_name_bg);

                    // Добавляем название города отправления
                    $city_name = new ImagickDraw();
                    $city_name->setFillColor(new ImagickPixel($theme->departure_color));
                    $city_name->setFont(storage_path('app/public/fonts/Rubik-Bold.ttf'));
                    $city_name->setFontSize(20);
                    $city_name->setGravity(Imagick::GRAVITY_CENTER);
                    $img->annotateImage($city_name, 0, -224, 0, 'Вылет из ' . $this->product->cities()->first()?->{'name_'.$lang});

                    // Добавляем цены
                    if ($this->product->cities()) {
                        foreach ($this->product->cities()->get() as $key => $city) {
                            // Добавляем дату
                            $city_date = new ImagickDraw();
                            $city_date->setFillColor(new ImagickPixel($theme->date_color));
                            $city_date->setFont(storage_path('app/public/fonts/Rubik-SemiBold.ttf'));
                            $city_date->setFontSize(16);
                            $city_date->setGravity(Imagick::GRAVITY_CENTER);
                            $city_date_x = $key ? 140 : -140;
                            $img->annotateImage($city_date, $city_date_x, 230, 0, Carbon::parse($city->date)->format('d.m') . ' на ' . $city->night_count . ' ночей');

                            // Добавляем фон цены
                            $price_background = $theme->price_background_transparency != 100
                                ? $theme->price_background . $theme->price_background_transparency
                                : $theme->price_background;

                            $city_cost_bg = new ImagickDraw();
                            $city_cost_bg->setStrokeOpacity(0);
                            $city_cost_bg->setFillColor(new ImagickPixel($price_background));
                            $city_cost_bg_x1 = $key ? 50 : 330;
                            $city_cost_bg_x2 = $key ? 210 : 490;
                            $city_cost_bg->roundRectangle($city_cost_bg_x1, 730, $city_cost_bg_x2, 760, 6, 6);
                            $img->drawImage($city_cost_bg);

                            // Добавляем цену
                            $city_cost = new ImagickDraw();
                            $city_cost->setFillColor(new ImagickPixel($theme->date_color));
                            $city_cost->setFont(storage_path('app/public/fonts/Rubik-SemiBold.ttf'));
                            $city_cost->setFontSize(16);
                            $city_cost->setGravity(Imagick::GRAVITY_CENTER);
                            $city_cost_x = $key ? -140 : 140;
                            $img->annotateImage($city_cost, $city_cost_x, 265, 0, 'от ' . number_format($city->cost, 0, '', ' ') . ' ₸');
                        }
                    }

                    // Добавляем подпись
                    if ($this->product->{'description_'.$lang}) {
                        $description = new ImagickDraw();
                        $description->setFillColor(new ImagickPixel($theme->description_color));
                        $description->setFont(storage_path('app/public/fonts/Rubik-Bold.ttf'));
                        $description->setFontSize(16);
                        $description->setGravity(Imagick::GRAVITY_CENTER);
                        $img->annotateImage($description, 0, 340, 0, $this->product->{'description_'.$lang});
                    }
                }

                $image_postfix = $type === 'image' ? '_'.Carbon::now()->timestamp : null;
                $image_path = "posts/{$type}/{$this->product->id}/{$this->attachment->id}/post_{$lang}{$image_postfix}.png";
                Storage::put($image_path, $img);

                if ($type === 'video') {
                    $video_path = "/{$this->attachment->path}{$this->attachment->name}.{$this->attachment->extension}";
                    $directory = "/posts/{$type}/{$this->product->id}/{$this->attachment->id}/";
                    $ffmpeg_helper = new FfmpegHelper();
                    $ffmpeg_helper->createPost($video_path, '/'.$image_path, $directory, $lang);
                }
            }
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

            $render = new Imagick();
            $render->setCompression(1);
            $render->newImage(1080, 1920, new ImagickPixel('transparent'));
            $render->setImageFormat('png');
            $render->setAntiAlias(true);

            if ($media->extension !== 'mp4') {
                // Добавляем фон
                $render_bg = new Imagick(Storage::disk('public')->path($media->physicalPath()));
                $render_bg->scaleImage(1080, 1920);
                $render->compositeImage($render_bg, Imagick::COMPOSITE_OVER, 0, 0);
            }

            foreach ($this->post->template()->first()->properties()->orderBy('order')->get() as $property) {
                if ($property->type === 'image') {
                    $image = $property->attachments()->first();
                    if ($image) {
                        $layer = new Imagick(Storage::disk('public')->path($image->physicalPath()));
                        $render->compositeImage($layer,
                            Imagick::COMPOSITE_OVER,
                            $property->position()->first()?->x1,
                            $property->position()->first()?->y1);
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
                    // Координаты
                    $layer->roundRectangle(
                        $property->position()->first()?->x1,
                        $property->position()->first()?->y1,
                        $property->position()->first()?->x2,
                        $property->position()->first()?->y2,
                        $property->data()->first()?->rx,
                        $property->data()->first()?->ry
                    );
                    $render->drawImage($layer);
                }
                if ($property->type === 'text') {
                    $layer = new ImagickDraw();
                    $layer->setFillColor(new ImagickPixel($property->color()->first()?->font_color));
                    $layer->setFillOpacity($property->color()->first()?->font_transparency / 100);
                    $layer->setFont(storage_path('app/public/fonts/Rubik-Bold.ttf'));
                    $layer->setFontSize($property->data()->first()?->font_size);
                    $layer->setGravity($property->position()->first()?->gravity);
                    $render->annotateImage(
                        $layer,
                        $property->position()->first()?->x1,
                        $property->position()->first()?->y1,
                        0,
                        $property->text()->where('post_id', $this->post->id)->first()?->text);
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
                    "/post/{$this->post->id}/{$time}.mp4"
                );
            }
        }
	}
