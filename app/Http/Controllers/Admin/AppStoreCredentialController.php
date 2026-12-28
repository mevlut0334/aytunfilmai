<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\AppStoreCredential;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AppStoreCredentialController extends Controller
{
    public function edit(App $app): View
    {
        return view('admin.store-settings.edit', [
            'app' => $app,
            'credential' => AppStoreCredential::where('app_id', $app->id)->first(),
        ]);
    }

    public function update(Request $request, App $app): RedirectResponse
    {
        $credential = AppStoreCredential::where('app_id', $app->id)->first();

        $validator = Validator::make($request->all(), [
            'android_package_name' => [
                'nullable', 'string', 'max:255',
                'regex:/^[A-Za-z]\w*(\.[A-Za-z]\w*)+$/',
                Rule::unique('app_store_credentials', 'android_package_name')->ignore($credential?->id),
            ],
            'ios_bundle_id' => [
                'nullable', 'string', 'max:255',
                'regex:/^[A-Za-z0-9\-]+(\.[A-Za-z0-9\-]+)+$/',
                Rule::unique('app_store_credentials', 'ios_bundle_id')->ignore($credential?->id),
            ],
            'ios_issuer_id' => ['nullable', 'uuid'],
            'ios_key_id' => ['nullable', 'string', 'regex:/^[A-Z0-9]{10}$/'],
            'ios_private_key' => [
                'nullable', 'string', 'max:5000',
                function (string $attribute, mixed $value, callable $fail) {
                    if (! is_string($value) || openssl_pkey_get_private($value) === false) {
                        $fail('.p8 anahtarı okunamadı. Dosyanın içeriğinin tamamını, BEGIN ve END satırlarıyla yapıştırın.');
                    }
                },
            ],
        ], [
            'android_package_name.regex' => 'Paket adı com.firma.uygulama biçiminde olmalıdır.',
            'android_package_name.unique' => 'Bu paket adı başka bir uygulamada kayıtlı.',
            'ios_bundle_id.regex' => 'Bundle ID com.firma.uygulama biçiminde olmalıdır.',
            'ios_bundle_id.unique' => 'Bu Bundle ID başka bir uygulamada kayıtlı.',
            'ios_issuer_id.uuid' => 'Issuer ID xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx biçiminde olmalıdır.',
            'ios_key_id.regex' => 'Key ID 10 karakter (büyük harf ve rakam) olmalıdır.',
        ]);

        // Anahtar, hata durumunda oturuma yazılmaz.
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->except('ios_private_key'));
        }

        $data = $validator->validated();

        // Boş bırakılırsa kayıtlı anahtar korunur.
        if (empty($data['ios_private_key'])) {
            unset($data['ios_private_key']);
        }

        AppStoreCredential::updateOrCreate(['app_id' => $app->id], $data);

        return redirect()->route('admin.store-settings.edit', $app)
            ->with('success', 'Mağaza ayarları kaydedildi.');
    }
}
