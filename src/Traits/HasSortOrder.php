<?php

namespace Atomcoder\LaravelReorderable\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasSortOrder
{
    public static function bootHasSortOrder(): void
    {
        static::creating(function ($model) {
            $sortColumn = $model->getSortColumnName();

            if (blank($model->{$sortColumn})) {
                $query = static::query();

                if (method_exists($model, 'getDefaultReorderGroupColumn')) {
                    $groupColumn = $model->getDefaultReorderGroupColumn();
                    if ($groupColumn) {
                        $query->where($groupColumn, $model->{$groupColumn});
                    }
                }

                $model->{$sortColumn} = ((int) $query->max($sortColumn)) + 1;
            }
        });
    }

    public function getSortColumnName(): string
    {
        return property_exists($this, 'sortColumn')
            ? $this->sortColumn
            : config('reorderable.sort_column', 'sort_order');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy($this->getSortColumnName());
    }

    public function moveToPosition(int $position, ?string $groupColumn = null, mixed $groupValue = null): void
    {
        $sortColumn = $this->getSortColumnName();

        $items = static::query()
            ->when($groupColumn, fn ($query) => $query->where($groupColumn, $groupValue))
            ->ordered()
            ->get();

        $items = $items->reject(fn ($item) => $item->getKey() === $this->getKey())->values();

        $position = max(1, min($position, $items->count() + 1));

        $items->splice($position - 1, 0, [$this]);

        foreach ($items->values() as $index => $item) {
            $item->{$sortColumn} = $index + 1;
            $item->saveQuietly();
        }
    }

    public static function reorderFromArray(array $orderedIds, ?string $groupColumn = null, mixed $groupValue = null): void
    {
        $instance = new static();
        $sortColumn = $instance->getSortColumnName();

        foreach (array_values($orderedIds) as $index => $id) {
            static::query()
                ->when($groupColumn, fn ($query) => $query->where($groupColumn, $groupValue))
                ->whereKey($id)
                ->update([$sortColumn => $index + 1]);
        }
    }

    public function getReorderKey(): mixed
    {
        return $this->getKey();
    }

    public function getReorderLabel(): string
    {
        return (string) ($this->name ?? $this->title ?? $this->label ?? $this->getKey());
    }
}
