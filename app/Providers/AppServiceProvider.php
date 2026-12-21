<?php

namespace App\Providers;

use App\Models\Stage;
use App\Models\Submission;
use App\Observers\StageObserver;
use App\Observers\SubmissionObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Submission::observe(SubmissionObserver::class);
        Stage::observe(StageObserver::class);
    }
}
