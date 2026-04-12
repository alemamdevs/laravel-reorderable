<?php

namespace Atomcoder\LaravelReorderable\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Atomcoder\LaravelReorderable\ReorderableServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            ReorderableServiceProvider::class,
        ];
    }
}
