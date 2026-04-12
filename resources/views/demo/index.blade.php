<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Reorderable Demo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="min-h-screen bg-gray-100">
    <div class="mx-auto max-w-4xl px-4 py-10">
        <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-semibold text-gray-900">Laravel Reorderable Demo</h1>
            <p class="mt-2 text-sm text-gray-600">This is the package demo page. Swap this demo data for a real model in your app.</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="mb-4 text-lg font-semibold text-gray-900">Blade Demo</h2>

                @include('reorderable::components.list', [
                    'items' => $items,
                    'modelClass' => $modelClass,
                    'title' => 'Blade Reorder List',
                    'listId' => 'blade-demo-list',
                ])
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="mb-4 text-lg font-semibold text-gray-900">Livewire Demo</h2>

                <livewire:reorderable-list
                    :items="$items"
                    :model-class="$modelClass"
                    title="Livewire Reorder List"
                    list-id="livewire-demo-list"
                />
            </div>
        </div>
    </div>

    @stack('scripts')
    @livewireScripts
</body>
</html>
