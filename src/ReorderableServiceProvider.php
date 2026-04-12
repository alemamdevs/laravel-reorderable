<?php

namespace Atomcoder\LaravelReorderable;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Atomcoder\LaravelReorderable\Commands\InstallCommand;
use Atomcoder\LaravelReorderable\Commands\MakeReorderableCommand;
use Atomcoder\LaravelReorderable\Livewire\ReorderableList;
use Atomcoder\LaravelReorderable\Support\ReorderManager;

class ReorderableServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/reorderable.php', 'reorderable');

        $this->app->singleton(ReorderManager::class, fn () => new ReorderManager());
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'reorderable');

        if (class_exists(Livewire::class) && $this->app->bound('livewire')) {
            Livewire::component('reorderable-list', ReorderableList::class);
        }

        $this->publishes([
            __DIR__ . '/../config/reorderable.php' => config_path('reorderable.php'),
        ], 'reorderable-config');

        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/reorderable'),
        ], 'reorderable-views');

        $this->publishes([
            __DIR__ . '/../database/migrations/add_sort_order_to_table.stub' => base_path('stubs/vendor/reorderable/add_sort_order_to_table.stub'),
        ], 'reorderable-stubs');

        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallCommand::class,
                MakeReorderableCommand::class,
            ]);
        }
    }
}
