<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\AppAdSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdSettingController extends Controller
{
    public function edit(App $app): View
    {
        return view('admin.ad-settings.edit', [
            'app' => $app,
            'setting' => AppAdSetting::where('app_id', $app->id)->first(),
        ]);
    }

    public function update(Request $request, App $app): RedirectResponse
    {
        // AdMob reklam birimi biçimi: ca-app-pub-16 rakam/10 rakam
        $rule = ['nullable', 'string', 'regex:/^ca-app-pub-\d{16}\/\d{10}$/'];

        $data = $request->validate([
            'android_rewarded_unit_id' => $rule,
            'ios_rewarded_unit_id' => $rule,
        ], [
            'android_rewarded_unit_id.regex' => 'Android reklam birimi kimliği ca-app-pub-XXXXXXXXXXXXXXXX/XXXXXXXXXX biçiminde olmalıdır.',
            'ios_rewarded_unit_id.regex' => 'iOS reklam birimi kimliği ca-app-pub-XXXXXXXXXXXXXXXX/XXXXXXXXXX biçiminde olmalıdır.',
        ]);

        AppAdSetting::updateOrCreate(['app_id' => $app->id], [
            'android_rewarded_unit_id' => $data['android_rewarded_unit_id'] ?? null,
            'ios_rewarded_unit_id' => $data['ios_rewarded_unit_id'] ?? null,
        ]);

        return redirect()->route('admin.ad-settings.edit', $app)
            ->with('success', 'Reklam ayarları kaydedildi.');
    }
}
