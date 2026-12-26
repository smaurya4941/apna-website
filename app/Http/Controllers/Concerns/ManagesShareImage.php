<?php

namespace App\Http\Controllers\Concerns;

use App\Support\ImageUpload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** The link preview picture from <x-admin.search-listing>, for models with an og_image column. */
trait ManagesShareImage
{
    /** Sets the new picture without saving the record. Returns the old file, to delete after saving. */
    protected function fillShareImage(Request $request, Model $record): ?string
    {
        $old = $record->og_image;

        if ($request->hasFile('share_image')) {
            $record->og_image = ImageUpload::storeForSharing($request->file('share_image'));
        } elseif ($request->boolean('remove_share_image')) {
            $record->og_image = null;
        } else {
            return null;
        }

        return $old;
    }
}
