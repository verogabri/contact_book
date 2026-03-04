<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Models\Task;
use App\Observers\TaskObserver;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // osserva task e applica TaskObserver, che farà qualosa quando un task viene creato o aggiornato
        Task::observe(TaskObserver::class);
    }
}
