<div class="space-y-4">
    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900">{{ $title ?? 'Reorder Items' }}</h2>
        <p class="mt-1 text-sm text-gray-500">Drag and drop the items below to save a new order.</p>
    </div>

    <ul
        id="{{ $listId ?? 'reorderable-list' }}"
        class="space-y-2"
        data-model="{{ $modelClass }}"
        data-endpoint="{{ route('reorderable.update') }}"
        data-group-column="{{ $groupColumn ?? '' }}"
        data-group-value="{{ $groupValue ?? '' }}"
    >
        @foreach ($items as $item)
            <li
                class="cursor-move rounded-xl border border-gray-200 bg-white px-4 py-3 shadow-sm transition hover:border-gray-300"
                data-id="{{ $item->getReorderKey() }}"
            >
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-gray-900">{{ $item->getReorderLabel() }}</p>
                    </div>
                    <div class="shrink-0 text-xs uppercase tracking-wide text-gray-400">Drag</div>
                </div>
            </li>
        @endforeach
    </ul>
</div>

@once
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
    @endpush
@endonce

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const list = document.getElementById(@json($listId ?? 'reorderable-list'));

            if (! list || list.dataset.bound === 'true') {
                return;
            }

            list.dataset.bound = 'true';

            new Sortable(list, {
                animation: 150,
                onEnd: function () {
                    const items = [...list.querySelectorAll('[data-id]')].map(item => item.dataset.id);

                    fetch(list.dataset.endpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            model: list.dataset.model,
                            items: items,
                            group_column: list.dataset.groupColumn || null,
                            group_value: list.dataset.groupValue || null
                        })
                    });
                }
            });
        });
    </script>
@endpush
