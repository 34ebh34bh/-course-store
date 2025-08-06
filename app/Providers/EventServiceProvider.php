<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Auth\Events\Registered;
use App\Listeners\listnerenewcourse;
use App\Events\eventnewcourse;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Сопоставление событий с их слушателями.
     */
    protected $listen = [
        eventnewcourse::class=>[
            listnerenewcourse::class
        ],
    ];

    /**
     * Загрузить любые события для вашего приложения.
     */
    public function boot(): void
    {
        // Можно оставить пустым, Laravel сам подгрузит события из $listen
    }

    /**
     * Указать, нужно ли автоматически обнаруживать события и слушателей.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false; // true — если хочешь использовать автообнаружение
    }
}
