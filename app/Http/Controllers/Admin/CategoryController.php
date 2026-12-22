<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\Category;
use App\Models\Language;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $appId = $request->integer('app') ?: null;

        $categories = Category::with(['app', 'translations'])
            ->withCount('series')
            ->when($appId, fn ($query) => $query->where('app_id', $appId))
            ->latest('id')
            ->get();

        return view('admin.categories.index', [
            'categories' => $categories,
            'apps' => App::orderBy('name')->get(),
            'appId' => $appId,
            'languages' => $this->languages(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.categories.form', [
            'category' => null,
            'values' => collect(),
            'apps' => App::orderBy('name')->get(),
            'appId' => $request->integer('app') ?: null,
            'languages' => $this->languages(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $languages = $this->languages();

        $data = $request->validate($this->translationRules($languages) + [
            'app_id' => ['required', 'exists:apps,id'],
        ], $this->messages());

        DB::transaction(function () use ($data, $languages) {
            $category = Category::create(['app_id' => $data['app_id']]);

            $this->saveTranslations($category, $data['translations'], $languages);
        });

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori eklendi.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', [
            'category' => $category,
            'values' => $category->translations->keyBy('language_id'),
            'apps' => App::orderBy('name')->get(),
            'appId' => $category->app_id,
            'languages' => $this->languages(),
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $languages = $this->languages();

        // Uygulama sonradan değiştirilemez, yalnızca çeviriler güncellenir.
        $data = $request->validate($this->translationRules($languages), $this->messages());

        DB::transaction(function () use ($category, $data, $languages) {
            $this->saveTranslations($category, $data['translations'], $languages);
            $category->touch();
        });

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori güncellendi.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        // Çeviriler ve dizi bağlantıları silinir (cascade), diziler kalır.
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori silindi.');
    }

    private function languages()
    {
        return Language::orderByDesc('is_default')->orderBy('name')->get();
    }

    private function translationRules($languages): array
    {
        $rules = ['translations' => ['required', 'array']];

        foreach ($languages as $language) {
            $rules["translations.{$language->id}.name"] = [$language->is_default ? 'required' : 'nullable', 'string', 'max:255'];
        }

        return $rules;
    }

    private function messages(): array
    {
        return [
            'app_id.required' => 'Uygulama seçmelisiniz.',
            'app_id.exists' => 'Seçilen uygulama bulunamadı.',
            'translations.required' => 'Kategori adını girmelisiniz.',
            'translations.*.name.required' => 'Varsayılan dildeki kategori adı zorunludur.',
            'translations.*.name.max' => 'Kategori adı en fazla 255 karakter olabilir.',
        ];
    }

    private function saveTranslations(Category $category, array $translations, $languages): void
    {
        foreach ($languages as $language) {
            $name = $translations[$language->id]['name'] ?? null;

            // Ad boşsa o dilin satırı tutulmaz.
            if (blank($name)) {
                $category->translations()->where('language_id', $language->id)->delete();

                continue;
            }

            $category->translations()->updateOrCreate(['language_id' => $language->id], ['name' => $name]);
        }
    }
}
