<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\HomeSection;
use App\Models\HomeSectionItem;
use App\Models\Language;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HomeSectionController extends Controller
{
    public function index(App $app): View
    {
        $sections = HomeSection::with(['translations', 'items.series.translations'])
            ->where('app_id', $app->id)
            ->orderBy('position')
            ->orderBy('id')
            ->get();

        return view('admin.home-sections.index', [
            'app' => $app,
            'sections' => $sections,
            'languages' => $this->languages(),
        ]);
    }

    public function create(App $app): View
    {
        return view('admin.home-sections.form', [
            'app' => $app,
            'section' => null,
            'values' => collect(),
            'languages' => $this->languages(),
        ]);
    }

    public function store(Request $request, App $app): RedirectResponse
    {
        $languages = $this->languages();

        $data = $request->validate($this->translationRules($languages), $this->messages());

        DB::transaction(function () use ($app, $data, $languages) {
            // Yeni satır en alta eklenir.
            $section = HomeSection::create([
                'app_id' => $app->id,
                'position' => (int) HomeSection::where('app_id', $app->id)->max('position') + 1,
            ]);

            $this->saveTranslations($section, $data['translations'], $languages);
        });

        return $this->toIndex($app, 'Satır eklendi.');
    }

    public function edit(App $app, HomeSection $section): View
    {
        $this->ensureSection($app, $section);

        return view('admin.home-sections.form', [
            'app' => $app,
            'section' => $section,
            'values' => $section->translations->keyBy('language_id'),
            'languages' => $this->languages(),
        ]);
    }

    public function update(Request $request, App $app, HomeSection $section): RedirectResponse
    {
        $this->ensureSection($app, $section);

        $languages = $this->languages();

        $data = $request->validate($this->translationRules($languages), $this->messages());

        DB::transaction(function () use ($section, $data, $languages) {
            $this->saveTranslations($section, $data['translations'], $languages);
            $section->touch();
        });

        return $this->toIndex($app, 'Satır güncellendi.');
    }

    public function destroy(App $app, HomeSection $section): RedirectResponse
    {
        $this->ensureSection($app, $section);

        // Başlıklar ve satırdaki dizi kayıtları silinir (cascade), diziler kalır.
        $section->delete();

        return $this->toIndex($app, 'Satır silindi.');
    }

    public function move(Request $request, App $app, HomeSection $section): RedirectResponse
    {
        $this->ensureSection($app, $section);

        $data = $request->validate(['direction' => ['required', 'in:up,down']]);

        $sections = HomeSection::where('app_id', $app->id)
            ->orderBy('position')
            ->orderBy('id')
            ->get();

        $this->reorder($sections, $section->id, $data['direction'] === 'up' ? -1 : 1);

        return $this->toIndex($app, 'Satır sırası güncellendi.');
    }

    public function addItem(Request $request, App $app, HomeSection $section): RedirectResponse
    {
        $this->ensureSection($app, $section);

        $data = $request->validate([
            'series_id' => [
                'required',
                'integer',
                // Yalnızca bu uygulamanın dizisi eklenebilir.
                Rule::exists('series', 'id')->where('app_id', $app->id),
                Rule::unique('home_section_items', 'series_id')->where('home_section_id', $section->id),
            ],
        ], $this->messages());

        $section->items()->create([
            'series_id' => $data['series_id'],
            'position' => (int) $section->items()->max('position') + 1,
        ]);

        return $this->toIndex($app, 'Dizi satıra eklendi.');
    }

    public function removeItem(App $app, HomeSection $section, HomeSectionItem $item): RedirectResponse
    {
        $this->ensureItem($app, $section, $item);

        $item->delete();

        return $this->toIndex($app, 'Dizi satırdan çıkarıldı.');
    }

    public function moveItem(Request $request, App $app, HomeSection $section, HomeSectionItem $item): RedirectResponse
    {
        $this->ensureItem($app, $section, $item);

        $data = $request->validate(['direction' => ['required', 'in:left,right']]);

        $this->reorder($section->items()->orderBy('id')->get(), $item->id, $data['direction'] === 'left' ? -1 : 1);

        return $this->toIndex($app, 'Dizi sırası güncellendi.');
    }

    private function ensureSection(App $app, HomeSection $section): void
    {
        abort_unless((int) $section->app_id === $app->id, 404);
    }

    private function ensureItem(App $app, HomeSection $section, HomeSectionItem $item): void
    {
        $this->ensureSection($app, $section);

        abort_unless((int) $item->home_section_id === $section->id, 404);
    }

    /**
     * Kaydı listede bir adım kaydırır ve sıra numaralarını yeniden verir.
     */
    private function reorder(Collection $records, int $id, int $step): void
    {
        $list = $records->values()->all();
        $from = $records->values()->search(fn ($record) => $record->id === $id);
        $to = $from + $step;

        // Zaten en baştaysa ya da en sondaysa bir şey yapılmaz.
        if ($to < 0 || $to >= count($list)) {
            return;
        }

        [$list[$from], $list[$to]] = [$list[$to], $list[$from]];

        DB::transaction(function () use ($list) {
            foreach ($list as $index => $record) {
                $record->update(['position' => $index + 1]);
            }
        });
    }

    private function toIndex(App $app, string $message): RedirectResponse
    {
        return redirect()->route('admin.home-sections.index', $app)
            ->with('success', $message);
    }

    private function languages()
    {
        return Language::orderByDesc('is_default')->orderBy('name')->get();
    }

    private function translationRules($languages): array
    {
        $rules = ['translations' => ['required', 'array']];

        foreach ($languages as $language) {
            $rules["translations.{$language->id}.title"] = [$language->is_default ? 'required' : 'nullable', 'string', 'max:255'];
        }

        return $rules;
    }

    private function messages(): array
    {
        return [
            'translations.required' => 'Satır başlığını girmelisiniz.',
            'translations.*.title.required' => 'Varsayılan dildeki satır başlığı zorunludur.',
            'translations.*.title.max' => 'Satır başlığı en fazla 255 karakter olabilir.',
            'series_id.required' => 'Dizi ID girmelisiniz.',
            'series_id.integer' => 'Dizi ID sayı olmalıdır.',
            'series_id.exists' => 'Bu ID ile bu uygulamaya ait bir dizi bulunamadı.',
            'series_id.unique' => 'Bu dizi satırda zaten var.',
        ];
    }

    private function saveTranslations(HomeSection $section, array $translations, $languages): void
    {
        foreach ($languages as $language) {
            $title = $translations[$language->id]['title'] ?? null;

            // Başlık boşsa o dilin satırı tutulmaz.
            if (blank($title)) {
                $section->translations()->where('language_id', $language->id)->delete();

                continue;
            }

            $section->translations()->updateOrCreate(['language_id' => $language->id], ['title' => $title]);
        }
    }
}
