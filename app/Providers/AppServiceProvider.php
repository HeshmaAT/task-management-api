<?php

namespace App\Providers;

use App\QueryFilters\Task\PriorityFilter;
use App\QueryFilters\Task\StatusFilter;
use App\QueryFilters\Task\TitleSearchFilter;
use App\Services\Task\ApplyTaskFiltersService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->tag([
            StatusFilter::class,
            PriorityFilter::class,
            TitleSearchFilter::class,
        ], 'task.query.filters');

        $this->app->singleton(ApplyTaskFiltersService::class, function (Application $app) {
            return new ApplyTaskFiltersService(
                $app->tagged('task.query.filters')
            );
        });
    }

    public function boot(): void
    {
        //
    }
}
