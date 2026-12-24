<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\ContentRequest;
use App\Models\CreditTransaction;
use App\Models\Language;
use App\Models\Series;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContentRequestController extends Controller
{
    public function index(Request $request): View
    {
        $developer = $request->user();

        // Yalnızca kendi açtığı ve hâlâ kendisine ait uygulamaların talepleri.
        $requests = ContentRequest::with(['app', 'series.translations'])
            ->where('developer_id', $developer->id)
            ->whereIn('app_id', $developer->apps()->pluck('id'))
            ->latest()
            ->orderByDesc('id')
            ->get();

        return view('developer.requests.index', [
            'requests' => $requests,
            'balance' => $developer->creditBalance(),
            'language' => $this->defaultLanguage(),
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        $developer = $request->user();
        $apps = $developer->apps()->orderBy('name')->get();

        if ($apps->isEmpty()) {
            return redirect()->route('developer.requests.index')
                ->withErrors(['app_id' => 'Talep açabilmek için adınıza tanımlı bir uygulama olmalı.']);
        }

        $balance = $developer->creditBalance();

        if ($balance < 1) {
            return redirect()->route('developer.credits')
                ->withErrors(['balance' => 'Talep açmak için bölüm hakkın yok.']);
        }

        return view('developer.requests.create', [
            'apps' => $apps,
            // Uygulama ID'sine göre gruplanmış diziler (devam talebi için).
            'seriesByApp' => Series::with('translations')
                ->whereIn('app_id', $apps->pluck('id'))
                ->orderBy('id')
                ->get()
                ->groupBy('app_id'),
            'balance' => $balance,
            'language' => $this->defaultLanguage(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $developer = $request->user();

        $data = $request->validate([
            // Yalnızca geliştiricinin kendi uygulaması kabul edilir.
            'app_id' => ['required', 'integer', Rule::exists('apps', 'id')->where('developer_id', $developer->id)],
            'kind' => ['required', 'in:new,continuation'],
            // Dizi, seçilen uygulamaya ait olmalıdır.
            'series_id' => [
                'exclude_if:kind,new',
                'required',
                'integer',
                Rule::exists('series', 'id')->where('app_id', $request->integer('app_id')),
            ],
            'note' => ['required', 'string', 'max:5000'],
            'episode_count' => ['required', 'integer', 'between:1,1000'],
        ], [
            'app_id.required' => 'Uygulama seçin.',
            'app_id.integer' => 'Seçilen uygulama geçersiz.',
            'app_id.exists' => 'Seçilen uygulama geçersiz.',
            'kind.required' => 'Talep türünü seçin.',
            'kind.in' => 'Seçilen talep türü geçersiz.',
            'series_id.required' => 'Devamı istenen diziyi seçin.',
            'series_id.integer' => 'Seçilen dizi geçersiz.',
            'series_id.exists' => 'Seçilen dizi bu uygulamaya ait değil.',
            'note.required' => 'Konu / senaryo zorunludur.',
            'note.max' => 'Konu / senaryo en fazla 5000 karakter olabilir.',
            'episode_count.required' => 'Bölüm sayısı zorunludur.',
            'episode_count.integer' => 'Bölüm sayısı tam sayı olmalıdır.',
            'episode_count.between' => 'Bölüm sayısı 1 ile 1000 arasında olmalıdır.',
        ]);

        $count = (int) $data['episode_count'];

        $saved = DB::transaction(function () use ($developer, $data, $count) {
            // Aynı anda gelen iki talep bakiyeyi eksiye düşüremesin diye geliştirici satırı kilitlenir.
            User::whereKey($developer->id)->lockForUpdate()->first();

            if ($developer->creditBalance() < $count) {
                return false;
            }

            $contentRequest = ContentRequest::create([
                'app_id' => $data['app_id'],
                'developer_id' => $developer->id,
                'is_continuation' => $data['kind'] === 'continuation',
                'series_id' => $data['series_id'] ?? null,
                'note' => $data['note'],
                'episode_count' => $count,
            ]);

            $developer->creditTransactions()->create([
                'amount' => -$count,
                'type' => CreditTransaction::TYPE_REQUEST,
                'content_request_id' => $contentRequest->id,
                'note' => 'Talep #'.$contentRequest->id,
                'created_by' => $developer->id,
            ]);

            return true;
        });

        if (! $saved) {
            return redirect()->route('developer.credits')
                ->withErrors(['balance' => 'Bakiyen bu talep için yetersiz.']);
        }

        return redirect()->route('developer.requests.index')->with('status', 'Talebin alındı.');
    }

    private function defaultLanguage(): Language
    {
        return Language::where('is_default', true)->firstOrFail();
    }
}
