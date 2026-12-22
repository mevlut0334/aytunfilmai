<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\UiTranslation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UiTranslationController extends Controller
{
    public function index()
    {
        $languages = $this->languages();
        $rows = UiTranslation::orderBy('key')->get()->groupBy('key');

        return view('admin.ui-translations.index', compact('languages', 'rows'));
    }

    public function create()
    {
        return view('admin.ui-translations.form', [
            'key' => null,
            'values' => [],
            'languages' => $this->languages(),
        ]);
    }

    public function store(Request $request)
    {
        $languages = $this->languages();

        $data = $request->validate($this->valueRules($languages) + [
            'key' => ['required', 'string', 'max:100', 'regex:/^[a-z0-9_]+(\.[a-z0-9_]+)*$/', 'unique:ui_translations,key'],
        ], $this->messages());

        $this->saveValues($data['key'], $data['values'], $languages);

        return redirect()->route('admin.ui-translations.index')
            ->with('success', 'Metin eklendi.');
    }

    public function edit(string $key)
    {
        $values = UiTranslation::where('key', $key)->pluck('value', 'language_id')->all();

        abort_if(empty($values), 404);

        return view('admin.ui-translations.form', [
            'key' => $key,
            'values' => $values,
            'languages' => $this->languages(),
        ]);
    }

    public function update(Request $request, string $key)
    {
        abort_unless(UiTranslation::where('key', $key)->exists(), 404);

        $languages = $this->languages();
        $data = $request->validate($this->valueRules($languages), $this->messages());

        $this->saveValues($key, $data['values'], $languages);

        return redirect()->route('admin.ui-translations.index')
            ->with('success', 'Metin güncellendi.');
    }

    public function destroy(string $key)
    {
        UiTranslation::where('key', $key)->delete();

        return redirect()->route('admin.ui-translations.index')
            ->with('success', 'Metin silindi.');
    }

    private function languages()
    {
        return Language::orderByDesc('is_default')->orderBy('name')->get();
    }

    private function valueRules($languages): array
    {
        $rules = ['values' => ['required', 'array']];

        foreach ($languages as $language) {
            $rules["values.{$language->id}"] = [
                $language->is_default ? 'required' : 'nullable',
                'string',
                'max:5000',
            ];
        }

        return $rules;
    }

    private function messages(): array
    {
        return [
            'key.required' => 'Anahtar zorunludur.',
            'key.max' => 'Anahtar en fazla 100 karakter olabilir.',
            'key.regex' => 'Anahtar yalnızca küçük harf, rakam, nokta ve alt çizgi içerebilir (örnek: my_list).',
            'key.unique' => 'Bu anahtar zaten kayıtlı.',
            'values.required' => 'Metin girmelisiniz.',
            'values.*.required' => 'Varsayılan dildeki metin zorunludur.',
            'values.*.max' => 'Metin en fazla 5000 karakter olabilir.',
        ];
    }

    private function saveValues(string $key, array $values, $languages): void
    {
        DB::transaction(function () use ($key, $values, $languages) {
            foreach ($languages as $language) {
                $value = $values[$language->id] ?? null;

                if (filled($value)) {
                    UiTranslation::updateOrCreate(
                        ['language_id' => $language->id, 'key' => $key],
                        ['value' => $value]
                    );
                } else {
                    UiTranslation::where('language_id', $language->id)->where('key', $key)->delete();
                }
            }
        });
    }
}
