<?php

namespace App\Jobs;

use App\Helpers\ImagickHelper;
use App\Models\Post;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class GeneratePost implements ShouldQueue
{
    use Queueable;

    public Post $post;

    /**
     * Create a new job instance.
     */
    public function __construct(Post $post)
    {
        $this->post = $post;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $imagick_helper = new ImagickHelper($this->post);
        try {
            $imagick_helper->generatePost();
        } catch (\ImagickDrawException|\ImagickException|\ImagickPixelException $e) {
            Log::error('Ошибка генерации - ' . $e->getMessage());
        }
    }
}
