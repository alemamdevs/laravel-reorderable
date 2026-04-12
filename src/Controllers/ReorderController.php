<?php

namespace Atomcoder\LaravelReorderable\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Atomcoder\LaravelReorderable\Support\ReorderManager;

class ReorderController extends Controller
{
    public function __construct(
        protected ReorderManager $manager
    ) {}

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'model' => ['required', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*' => ['required'],
            'group_column' => ['nullable', 'string'],
            'group_value' => ['nullable'],
        ]);

        $this->manager->reorder(
            $validated['model'],
            $validated['items'],
            $validated['group_column'] ?? null,
            $validated['group_value'] ?? null
        );

        return response()->json([
            'success' => true,
            'message' => 'Order updated successfully.',
        ]);
    }
}
