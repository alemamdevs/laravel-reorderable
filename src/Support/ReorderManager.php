<?php

namespace Atomcoder\LaravelReorderable\Support;

use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;
use Atomcoder\LaravelReorderable\Events\ItemsReordered;

class ReorderManager
{
    public function reorder(string $modelClass, array $orderedIds, ?string $groupColumn = null, mixed $groupValue = null): void
    {
        $this->guardModel($modelClass);
        $this->authorize($modelClass);

        $modelClass::reorderFromArray($orderedIds, $groupColumn, $groupValue);

        event(new ItemsReordered($modelClass, $orderedIds, $groupColumn, $groupValue));
    }

    protected function guardModel(string $modelClass): void
    {
        if (! class_exists($modelClass)) {
            throw new InvalidArgumentException("Model class [{$modelClass}] does not exist.");
        }

        if (! is_subclass_of($modelClass, Model::class)) {
            throw new InvalidArgumentException("Class [{$modelClass}] must extend Eloquent Model.");
        }

        if (! method_exists($modelClass, 'reorderFromArray')) {
            throw new InvalidArgumentException("Model [{$modelClass}] must use HasSortOrder trait.");
        }

        $allowed = config('reorderable.allowed_models', []);

        if (! empty($allowed) && ! in_array($modelClass, $allowed, true)) {
            throw new InvalidArgumentException("Model [{$modelClass}] is not allowed for reordering.");
        }
    }

    protected function authorize(string $modelClass): void
    {
        $callback = config('reorderable.authorize');

        if (is_callable($callback) && call_user_func($callback, request(), $modelClass) !== true) {
            abort(403, 'You are not authorized to reorder these items.');
        }
    }
}
