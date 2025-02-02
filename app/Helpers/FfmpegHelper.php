<?php

	namespace App\Helpers;

    use App\Models\Post;
    use Carbon\Carbon;
    use FFMpeg\Format\Video\X264;
    use Illuminate\Support\Facades\Storage;
    use ProtoneMedia\LaravelFFMpeg\Filters\WatermarkFactory;
    use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;

    class FfmpegHelper
	{
        public function createPost(string $video_path, string $watermark_path, string $directory, string $lang) {
            $postfix = Carbon::now()->timestamp;

            FFMpeg::open($video_path)
                ->resize(540, 960)
                ->addWatermark(function(WatermarkFactory $watermark) use($watermark_path) {
                    $watermark->open($watermark_path);
                })
                ->export()
                ->inFormat(new X264)
                ->save("{$directory}post_{$lang}_{$postfix}.mp4");

            Storage::delete($watermark_path);
        }

        public function generatePost(Post $post, string $path, string $watermark_path, string $directory): void
        {
            FFMpeg::open($path)
                ->resize(1080, 1920)
                ->addWatermark(function(WatermarkFactory $watermark) use($watermark_path) {
                    $watermark->open($watermark_path);
                })
                ->export()
                ->inFormat(new X264)
                ->save($directory);
            Storage::delete($watermark_path);
            $post->render_path = $directory;
            $post->render_type = 'video';
            $post->save();
        }
	}
