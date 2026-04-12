<?php

use Illuminate\Support\Facades\Route;
use Atomcoder\LaravelReorderable\Controllers\DemoController;
use Atomcoder\LaravelReorderable\Controllers\ReorderController;

Route::middleware(config('reorderable.middleware', ['web']))
    ->prefix(config('reorderable.route_prefix', 'reorderable'))
    ->group(function () {
        Route::post('/update', [ReorderController::class, 'update'])->name('reorderable.update');
    });

if (config('reorderable.demo.enabled', false)) {
    Route::middleware(config('reorderable.demo.middleware', ['web']))
        ->prefix(config('reorderable.route_prefix', 'reorderable'))
        ->group(function () {
            Route::get('/demo', [DemoController::class, 'index'])->name('reorderable.demo');
        });
}
