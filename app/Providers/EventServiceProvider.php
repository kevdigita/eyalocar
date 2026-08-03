<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        \App\Events\NewCarRequestCreated::class => [
            \App\Listeners\SendCarRequestNotification::class,
        ],
        \App\Events\NewDriverRequestCreated::class => [
            \App\Listeners\SendDriverRequestNotification::class,
        ],
        \App\Events\NewGuideRequestCreated::class => [
            \App\Listeners\SendGuideRequestNotification::class,
        ],
        \App\Events\NewFleetRequestCreated::class => [
            \App\Listeners\SendFleetRequestNotification::class,
        ],
        \App\Events\NewPickupRequestCreated::class => [
            \App\Listeners\SendPickupRequestNotification::class,
        ],
        \App\Events\AgentRequestReceived::class => [
            \App\Listeners\SendAgentRequestNotification::class,
        ],
    ];

    public function boot(): void
    {
        //
    }
}
