<?php

namespace Atomcoder\LaravelReorderable\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ItemsReordered
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public string $modelClass,
        public array $items,
        public ?string $groupColumn = null,
        public mixed $groupValue = null
    ) {}
}
