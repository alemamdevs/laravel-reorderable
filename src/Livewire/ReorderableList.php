<?php

namespace Atomcoder\LaravelReorderable\Livewire;

use Livewire\Attributes\Locked;
use Livewire\Component;
use Atomcoder\LaravelReorderable\Support\ReorderManager;

class ReorderableList extends Component
{
    public array $orderedItems = [];

    #[Locked]
    public string $modelClass;

    #[Locked]
    public ?string $groupColumn = null;

    #[Locked]
    public mixed $groupValue = null;

    #[Locked]
    public string $title = 'Reorder Items';

    #[Locked]
    public string $listId = 'reorderable-livewire-list';

    public function mount(iterable $items, string $modelClass, ?string $groupColumn = null, mixed $groupValue = null, string $title = 'Reorder Items', string $listId = 'reorderable-livewire-list'): void
    {
        $this->orderedItems = collect($items)->map(fn ($item) => [
            'id' => $item->getReorderKey(),
            'label' => $item->getReorderLabel(),
        ])->values()->all();

        $this->modelClass = $modelClass;
        $this->groupColumn = $groupColumn;
        $this->groupValue = $groupValue;
        $this->title = $title;
        $this->listId = $listId;
    }

    public function saveOrder(array $items, ReorderManager $manager): void
    {
        $this->orderedItems = $items;

        $manager->reorder(
            $this->modelClass,
            collect($items)->pluck('id')->all(),
            $this->groupColumn,
            $this->groupValue
        );

        $this->dispatch('reorderable-saved');
    }

    public function render()
    {
        return view('reorderable::livewire.list');
    }
}
