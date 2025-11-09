<?php

namespace App\Providers;

use App\Models\Reservation;
use App\Policies\ReservationPolicy;
use App\Models\Feedback;
use App\Policies\FeedbackPolicy;
use App\Models\HousekeepingTask;
use App\Policies\HousekeepingTaskPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Reservation::class => ReservationPolicy::class,
        Feedback::class => FeedbackPolicy::class,
          HousekeepingTask::class => HousekeepingTaskPolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}