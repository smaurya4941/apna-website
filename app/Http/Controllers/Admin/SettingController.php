<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingsRequest;
use App\Models\Setting;
use App\Support\ImageUpload;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit');
    }

    public function update(SettingsRequest $request): RedirectResponse
    {
        $oldImage = Setting::firstWhere('key', 'share_image')?->value;
        $image = match (true) {
            $request->hasFile('share_image') => ImageUpload::storeForSharing($request->file('share_image')),
            $request->boolean('remove_share_image') => null,
            default => $oldImage,
        };

        DB::transaction(function () use ($request, $image) {
            foreach (Setting::KEYS as $key) {
                $value = $key === 'share_image' ? $image : $request->validated($key);

                if (filled($value)) {
                    Setting::updateOrCreate(['key' => $key], ['value' => $value]);
                } else {
                    Setting::firstWhere('key', $key)?->delete();
                }
            }
        });

        // Once more after the commit: a visitor may have cached the old values meanwhile.
        Setting::forgetCache();

        if ($image !== $oldImage) {
            Media::delete($oldImage);
        }

        return redirect()->route('admin.settings.edit')->with('success', 'Company settings were saved.');
    }
}
