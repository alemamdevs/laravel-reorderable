<?php

namespace Atomcoder\LaravelReorderable\Controllers;

use Illuminate\Routing\Controller;

class DemoController extends Controller
{
    public function index()
    {
        $items = collect([
            new class {
                public function getReorderKey(): mixed { return 1; }
                public function getReorderLabel(): string { return 'First Item'; }
            },
            new class {
                public function getReorderKey(): mixed { return 2; }
                public function getReorderLabel(): string { return 'Second Item'; }
            },
            new class {
                public function getReorderKey(): mixed { return 3; }
                public function getReorderLabel(): string { return 'Third Item'; }
            },
        ]);

        return view('reorderable::demo.index', [
            'items' => $items,
            'modelClass' => 'App\\Models\\Task',
        ]);
    }
}
