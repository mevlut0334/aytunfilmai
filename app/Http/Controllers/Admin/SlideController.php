<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\Language;
use App\Models\Slide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SlideController extends Controller
{
    public function index(App $app): View
    {
        return view('admin.slides.index', [
            'app' => $app,
            'slides' => $this->slidesOf($app),
            'languages' => $this->languages(),
        ]);
    }

    public function create(App $app): View
    {
        return view('admin.slides.form', [
            'app' => $app,
            'slide' => null,
            'values' => collect(),
            'languages' => $this->languages(),
        ]);
    }

    public function store(Request $request, App $app): RedirectResponse
    {
        $languages = $this->languages();

        $data = $request->validate($this->rules($languages), $this->messages());

        DB::transaction(function () use ($app, $data, $languages) {
            // Yeni slayt en sona eklenir.
            $slide = Slide::create([
                'app_id' => $app->id,
                'link_url' => $data['link_url'],
                'position' => (int) Slide::where('app_id', $app->id)->max('position') + 1,
            ]);

            $this->saveTranslations($slide, $data['translations'], $languages);
        });

        return $this->toIndex($app, 'Slayt eklendi.');
    }

    public function edit(App $app, Slide $slide): View
    {
        $this->ensureSlide($app, $slide);

        return view('admin.slides.form', [
            'app' => $app,
            'slide' => $slide,
            'values' => $slide->translations->keyBy('language_id'),
            'languages' => $this->languages(),
        ]);
    }

    public function update(Request $request, App $app, Slide $slide): RedirectResponse
    {
        $this->ensureSlide($app, $slide);

        $languages = $this->languages();

        $data = $request->validate($this->rules($languages), $this->messages());

        DB::transaction(function () use ($slide, $data, $languages) {
            $slide->update(['link_url' => $data['link_url']]);
            $this->saveTranslations($slide, $data['translations'], $languages);
            $slide->touch();
        });

        return $this->toIndex($app, 'Slayt güncellendi.');
    }

    public function destroy(App $app, Slide $slide): RedirectResponse
    {
        $this->ensureSlide($app, $slide);

        // Görsel linkleri de silinir (cascade).
        $slide->delete();

        return $this->toIndex($app, 'Slayt silindi.');
    }

    public function move(Request $request, App $app, Slide $slide): RedirectResponse
    {
        $this->ensureSlide($app, $slide);

        $data = $request->validate(['direction' => ['required', 'in:up,down']]);

        $this->reorder($this->slidesOf($app), $slide->id, $data['direction'] === 'up' ? -1 : 1);

        return $this->toIndex($app, 'Slayt sırası güncellendi.');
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

    private function slidesOf(App $app)
    {
        return Slide::with('translations')
            ->where('app_id', $app->id)
            ->orderBy('position')
            ->orderBy('id')
            ->get();
    }

    private function ensureSlide(App $app, Slide $slide): void
    {
        abort_unless((int) $slide->app_id === $app->id, 404);
    }

    private function toIndex(App $app, string $message): RedirectResponse
    {
        return redirect()->route('admin.slides.index', $app)
            ->with('success', $message);
    }

    private function languages()
    {
        return Language::orderByDesc('is_default')->orderBy('name')->get();
    }

    private function rules($languages): array
    {
        $rules = [
            'link_url' => ['required', 'url:http,https', 'max:2048'],
            'translations' => ['required', 'array'],
        ];

        foreach ($languages as $language) {
            $rules["translations.{$language->id}.image_url"] = [$language->is_default ? 'required' : 'nullable', 'url:http,https', 'max:2048'];
        }

        return $rules;
    }

    private function messages(): array
    {
        return [
            'link_url.required' => 'Slayt linkini girmelisiniz.',
            'link_url.url' => 'Slayt linki http:// ya da https:// ile başlayan geçerli bir adres olmalıdır.',
            'link_url.max' => 'Slayt linki en fazla 2048 karakter olabilir.',
            'translations.required' => 'Görsel linkini girmelisiniz.',
            'translations.*.image_url.required' => 'Varsayılan dildeki görsel linki zorunludur.',
            'translations.*.image_url.url' => 'Görsel linki http:// ya da https:// ile başlayan geçerli bir adres olmalıdır.',
            'translations.*.image_url.max' => 'Görsel linki en fazla 2048 karakter olabilir.',
        ];
    }

    private function saveTranslations(Slide $slide, array $translations, $languages): void
    {
        foreach ($languages as $language) {
            $imageUrl = $translations[$language->id]['image_url'] ?? null;

            // Link boşsa o dilin satırı tutulmaz.
            if (blank($imageUrl)) {
                $slide->translations()->where('language_id', $language->id)->delete();

                continue;
            }

            $slide->translations()->updateOrCreate(['language_id' => $language->id], ['image_url' => $imageUrl]);
        }
    }
}
