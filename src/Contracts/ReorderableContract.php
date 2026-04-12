<?php

namespace Atomcoder\LaravelReorderable\Contracts;

interface ReorderableContract
{
    public function getReorderKey(): mixed;

    public function getReorderLabel(): string;
}
