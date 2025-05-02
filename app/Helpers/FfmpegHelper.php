<?php

	namespace App\Helpers;

    use App\Models\Post;
    use FFMpeg\Format\Video\X264;
    use Illuminate\Support\Facades\Storage;
    use ProtoneMedia\LaravelFFMpeg\FFMpeg\CopyFormat;
    use ProtoneMedia\LaravelFFMpeg\Filters\WatermarkFactory;
    use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;

    class FfmpegHelper
	{
        public function generatePost(Post $post, string $path, string $watermark_path, string $directory, int $width = 1080, int $height = 1920): void
        {
            FFMpeg::open($path)
                //->resize($width, $height)
                ->addWatermark(function(WatermarkFactory $watermark) use($watermark_path) {
                    $watermark->open($watermark_path);
                })
                ->export()
                ->inFormat(new CopyFormat)
                ->save($directory);
            Storage::delete($watermark_path);
            $post->render_path = $directory;
            $post->render_type = 'video';
            $post->save();
        }
	}
