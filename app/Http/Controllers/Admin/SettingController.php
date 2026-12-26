<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingsRequest;
use App\Models\Setting;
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
        DB::transaction(function () use ($request) {
            foreach (Setting::KEYS as $key) {
                $value = $request->validated($key);

                if (filled($value)) {
                    Setting::updateOrCreate(['key' => $key], ['value' => $value]);
                } else {
                    Setting::firstWhere('key', $key)?->delete();
                }
            }
        });

        // Once more after the commit: a visitor may have cached the old values meanwhile.
        Setting::forgetCache();

        return redirect()->route('admin.settings.edit')->with('success', 'Company settings were saved.');
    }
}
