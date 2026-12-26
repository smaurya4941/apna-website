<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** Ordering and publishing for models with sort_order and is_published columns. */
trait ManagesListedContent
{
    /** @param class-string<Model> $model */
    protected function saveOrder(Request $request, string $model): JsonResponse
    {
        $table = (new $model)->getTable();

        $ids = $request->validate([
            'ids' => ['required', 'array', 'max:500'],
            'ids.*' => ['required', 'integer', 'distinct', Rule::exists($table, 'id')],
        ])['ids'];

        DB::transaction(function () use ($ids, $table) {
            foreach (array_values($ids) as $index => $id) {
                // Without Eloquent, so moving a row does not count as a content update.
                DB::table($table)->where('id', $id)->update(['sort_order' => $index + 1]);
            }
        });

        return response()->json(['message' => 'Order saved.']);
    }

    protected function togglePublished(Model $record, string $label): RedirectResponse
    {
        $record->update(['is_published' => ! $record->is_published]);

        return back()->with('success', $label.($record->is_published ? ' is now visible on the website.' : ' is now hidden from the website.'));
    }

    /** @param class-string<Model> $model */
    protected function nextPosition(string $model): int
    {
        return (int) $model::query()->max('sort_order') + 1;
    }
}
