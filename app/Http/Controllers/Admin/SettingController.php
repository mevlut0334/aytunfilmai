<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'purchaseUrl' => Setting::get(Setting::PURCHASE_URL),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'purchase_url' => ['nullable', 'string', 'max:2000', 'url:http,https'],
        ], [
            'purchase_url.max' => 'Satın alma linki en fazla 2000 karakter olabilir.',
            'purchase_url.url' => 'Satın alma linki http:// ya da https:// ile başlayan geçerli bir adres olmalıdır.',
        ]);

        Setting::set(Setting::PURCHASE_URL, $data['purchase_url'] ?? null);

        return redirect()->route('admin.settings.edit')->with('status', 'Ayarlar kaydedildi.');
    }
}
