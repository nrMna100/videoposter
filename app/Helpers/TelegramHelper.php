<?php

	namespace App\Helpers;

	use App\Models\NotificationChannel;
    use Illuminate\Support\Facades\Http;

    class TelegramHelper
	{
        private array $channels;

        public function __construct()
        {
            $this->channels = NotificationChannel::where('processor', 'telegram')
                ->where('is_available', true)
                ->pluck('contact')
                ->toArray();
        }

        /**
         * Валидация сообщения на спецсимволы
         *
         * @see https://core.telegram.org/bots/api#markdownv2-style
         *
         * @param string $string
         *
         * @return string
         */
        public function escapeMarkdownV2(string $string): string
        {
            return str_replace(
                ['_', '*', '[', ']', '(', ')', '~', '`', '>', '#', '+', '-', '=', '|', '{', '}', '.', '!'],
                ['\_', '\*', '\[', '\]', '\(', '\)', '\~', '\`', '\>', '\#', '\+', '\-', '\=', '\|', '\{', '\}', '\.', '\!'],
                $string
            );
        }

        /**
         * Send message
         *
         * @param string|null $message
         * @return array|null
         */
        public function sendMessage(string $message = null): ?array
        {
            $token = config('credentials.telegram.bot.access_token');
            $response_arr = [];

            if ($this->channels) {
                foreach ($this->channels as $channel) {
                    $payload = [
                        'chat_id'                   => $channel,
                        'parse_mode'                => 'MarkdownV2',
                        'text'                      => $message,
                        'disable_web_page_preview'  => true
                    ];
                    if ($message) {
                        $payload['text'] = $message;
                    }

                    $response = Http::post("https://api.telegram.org/bot{$token}/sendMessage", $payload);

                    $response_arr[] = [$channel => $response->json()];
                }
            }

            return $response_arr;
        }

        /**
         * Send photo
         *
         * @param string $photo | Valid url link
         * @param string|null $caption
         * @param string|null $url
         * @return array|null
         */
        public function sendPhoto(string $photo, string $caption = null, string $url = null): ?array
        {
            $token = config('credentials.telegram.bot.access_token');
            $response_arr = [];

            if ($this->channels) {
                foreach ($this->channels as $channel) {
                    if ($photo) {
                        $payload = [
                            'chat_id'                   => $channel,
                            'photo'                     => $photo,
                            'caption'                   => $caption,
                            'disable_web_page_preview'  => true,
                        ];
                        if ($url) {
                            $payload['reply_markup'] = [
                                'inline_keyboard' => [
                                    [
                                        [
                                            'text' => 'ПЕРЕЙТИ',
                                            'url' => $url
                                        ]
                                    ]
                                ],
                            ];
                        }

                        $response = Http::post("https://api.telegram.org/bot{$token}/sendPhoto", $payload);

                        $response_arr[] = [$channel => $response->json()];
                    }
                }
            }

            return $response_arr;
        }

        /**
         * Send video
         *
         * @param string $video | Valid url link
         * @return array|null
         */
        public function sendVideo(string $video): ?array
        {
            $token = config('credentials.telegram.bot.access_token');
            $response_arr = [];

            if ($this->channels) {
                foreach ($this->channels as $channel) {
                    if ($video) {
                        $payload = [
                            'chat_id' => $channel,
                            'video'   => $video
                        ];

                        $response = Http::post("https://api.telegram.org/bot{$token}/sendVideo", $payload);

                        $response_arr[] = [$channel => $response->json()];
                    }
                }
            }

            return $response_arr;
        }
	}
