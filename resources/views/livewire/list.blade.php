<div class="space-y-4">
    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900">{{ $title }}</h2>
        <p class="mt-1 text-sm text-gray-500">Drag and drop the items below to save a new order.</p>
    </div>

    <ul
        x-data
        x-init="
            new Sortable($el, {
                animation: 150,
                onEnd() {
                    const items = [...$el.querySelectorAll('[data-id]')].map(item => ({
                        id: item.dataset.id,
                        label: item.dataset.label
                    }));

                    $wire.saveOrder(items);
                }
            });
        "
        id="{{ $listId }}"
        class="space-y-2"
    >
        @foreach ($orderedItems as $item)
            <li
                wire:key="reorderable-item-{{ $item['id'] }}"
                class="cursor-move rounded-xl border border-gray-200 bg-white px-4 py-3 shadow-sm transition hover:border-gray-300"
                data-id="{{ $item['id'] }}"
                data-label="{{ $item['label'] }}"
            >
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-gray-900">{{ $item['label'] }}</p>
                    </div>
                    <div class="shrink-0 text-xs uppercase tracking-wide text-gray-400">Drag</div>
                </div>
            </li>
        @endforeach
    </ul>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
</div>
