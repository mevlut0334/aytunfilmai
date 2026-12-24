<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Episode;
use App\Models\Language;
use App\Models\Season;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EpisodeController extends Controller
{
    private const FIELDS = ['title', 'description', 'cover_url', 'poster_url'];

    public function index(Season $season): View
    {
        return view('admin.episodes.index', [
            'season' => $season,
            'series' => $season->series,
            'episodes' => $season->episodes()->with(['translations', 'videos'])->get(),
            'languages' => $this->languages(),
        ]);
    }

    public function create(Season $season): View
    {
        return view('admin.episodes.form', [
            'season' => $season,
            'series' => $season->series,
            'episode' => null,
            'values' => collect(),
            'videos' => collect(),
            'durations' => collect(),
            'nextNumber' => (int) $season->episodes()->max('number') + 1,
            'languages' => $this->languages(),
        ]);
    }

    public function store(Request $request, Season $season): RedirectResponse
    {
        $languages = $this->languages();

        $data = $request->validate($this->rules($season, $languages), $this->messages());

        DB::transaction(function () use ($season, $data, $languages) {
            // Bölümün uygulaması her zaman sezonundan alınır.
            $episode = Episode::create([
                'app_id' => $season->app_id,
                'season_id' => $season->id,
                'number' => $data['number'],
            ]);

            $this->saveTranslations($episode, $data['translations'], $languages);
            $this->saveVideos($episode, $data['translations'], $languages);
        });

        return redirect()->route('admin.episodes.index', $season)
            ->with('success', 'Bölüm eklendi.');
    }

    public function edit(Episode $episode): View
    {
        $videos = $episode->videos->keyBy('language_id');

        return view('admin.episodes.form', [
            'season' => $episode->season,
            'series' => $episode->season->series,
            'episode' => $episode,
            'values' => $episode->translations->keyBy('language_id'),
            'videos' => $videos,
            'durations' => $videos->map(fn ($video) => $this->formatDuration($video->duration_seconds)),
            'nextNumber' => $episode->number,
            'languages' => $this->languages(),
        ]);
    }

    public function update(Request $request, Episode $episode): RedirectResponse
    {
        $languages = $this->languages();

        $data = $request->validate($this->rules($episode->season, $languages, $episode), $this->messages());

        DB::transaction(function () use ($episode, $data, $languages) {
            $episode->update(['number' => $data['number']]);
            $this->saveTranslations($episode, $data['translations'], $languages);
            $this->saveVideos($episode, $data['translations'], $languages);
            $episode->touch();
        });

        return redirect()->route('admin.episodes.index', $episode->season_id)
            ->with('success', 'Bölüm güncellendi.');
    }

    public function togglePublish(Episode $episode): RedirectResponse
    {
        $episode->is_published = ! $episode->is_published;

        // published_at yalnızca ilk yayında yazılır, sonradan değişmez.
        if ($episode->is_published) {
            $episode->published_at ??= now();
        }

        $episode->save();

        $message = $episode->is_published
            ? "{$episode->number}. bölüm yayına alındı."
            : "{$episode->number}. bölüm pasife alındı.";

        return redirect()->route('admin.episodes.index', $episode->season_id)
            ->with('success', $message);
    }

    public function togglePremium(Episode $episode): RedirectResponse
    {
        $episode->is_premium = ! $episode->is_premium;
        $episode->save();

        $message = $episode->is_premium
            ? "{$episode->number}. bölüm premium yapıldı."
            : "{$episode->number}. bölüm serbest yapıldı.";

        return redirect()->route('admin.episodes.index', $episode->season_id)
            ->with('success', $message);
    }

    public function destroy(Episode $episode): RedirectResponse
    {
        $seasonId = $episode->season_id;

        // Çeviriler ve videolar veritabanında bölümle birlikte silinir (cascade).
        $episode->delete();

        return redirect()->route('admin.episodes.index', $seasonId)
            ->with('success', 'Bölüm silindi.');
    }

    private function languages()
    {
        return Language::orderByDesc('is_default')->orderBy('name')->get();
    }

    private function rules(Season $season, $languages, ?Episode $episode = null): array
    {
        $rules = [
            'number' => [
                'required',
                'integer',
                'min:1',
                'max:999',
                Rule::unique('episodes', 'number')->where('season_id', $season->id)->ignore($episode?->id),
            ],
            'translations' => ['required', 'array'],
        ];

        foreach ($languages as $language) {
            $prefix = "translations.{$language->id}";

            $rules["{$prefix}.title"] = ['nullable', 'string', 'max:255'];
            $rules["{$prefix}.description"] = ['nullable', 'string', 'max:5000'];
            $rules["{$prefix}.cover_url"] = ['nullable', 'url:http,https', 'max:2048'];
            $rules["{$prefix}.poster_url"] = ['nullable', 'url:http,https', 'max:2048'];
            // Süre girildiyse video linki de girilmelidir.
            $rules["{$prefix}.video_url"] = ['nullable', "required_with:{$prefix}.duration", 'url:http,https', 'max:2048'];
            $rules["{$prefix}.duration"] = ['nullable', 'regex:/^\d{1,4}:[0-5]\d$/'];
        }

        return $rules;
    }

    private function messages(): array
    {
        return [
            'number.required' => 'Bölüm numarası zorunludur.',
            'number.integer' => 'Bölüm numarası tam sayı olmalıdır.',
            'number.min' => 'Bölüm numarası en az 1 olmalıdır.',
            'number.max' => 'Bölüm numarası en fazla 999 olabilir.',
            'number.unique' => 'Bu sezonda bu numarada bir bölüm zaten var.',
            'translations.*.title.max' => 'Başlık en fazla 255 karakter olabilir.',
            'translations.*.description.max' => 'Açıklama en fazla 5000 karakter olabilir.',
            'translations.*.cover_url.url' => 'Kapak linki http:// ya da https:// ile başlayan geçerli bir adres olmalıdır.',
            'translations.*.cover_url.max' => 'Kapak linki en fazla 2048 karakter olabilir.',
            'translations.*.poster_url.url' => 'Afiş linki http:// ya da https:// ile başlayan geçerli bir adres olmalıdır.',
            'translations.*.poster_url.max' => 'Afiş linki en fazla 2048 karakter olabilir.',
            'translations.*.video_url.required_with' => 'Süre girdiniz, video linkini de girin.',
            'translations.*.video_url.url' => 'Video linki http:// ya da https:// ile başlayan geçerli bir adres olmalıdır.',
            'translations.*.video_url.max' => 'Video linki en fazla 2048 karakter olabilir.',
            'translations.*.duration.regex' => 'Süre dakika:saniye biçiminde olmalıdır (ör. 12:30).',
        ];
    }

    private function saveTranslations(Episode $episode, array $translations, $languages): void
    {
        foreach ($languages as $language) {
            $input = $translations[$language->id] ?? [];

            $values = [];
            foreach (self::FIELDS as $field) {
                $values[$field] = $input[$field] ?? null;
            }

            // Bir dilde hiçbir alan dolu değilse o dilin satırı tutulmaz.
            if (collect($values)->filter(fn ($value) => filled($value))->isEmpty()) {
                $episode->translations()->where('language_id', $language->id)->delete();

                continue;
            }

            $episode->translations()->updateOrCreate(['language_id' => $language->id], $values);
        }
    }

    private function saveVideos(Episode $episode, array $translations, $languages): void
    {
        foreach ($languages as $language) {
            $input = $translations[$language->id] ?? [];

            // Video linki boşsa o dilin video satırı tutulmaz.
            if (blank($input['video_url'] ?? null)) {
                $episode->videos()->where('language_id', $language->id)->delete();

                continue;
            }

            $episode->videos()->updateOrCreate(['language_id' => $language->id], [
                'video_url' => $input['video_url'],
                'duration_seconds' => $this->parseDuration($input['duration'] ?? null),
            ]);
        }
    }

    private function parseDuration(?string $duration): ?int
    {
        if (blank($duration)) {
            return null;
        }

        [$minutes, $seconds] = explode(':', $duration);

        return (int) $minutes * 60 + (int) $seconds;
    }

    private function formatDuration(?int $seconds): ?string
    {
        if ($seconds === null) {
            return null;
        }

        return sprintf('%d:%02d', intdiv($seconds, 60), $seconds % 60);
    }
}
