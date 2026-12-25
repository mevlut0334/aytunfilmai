<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AutonomousController extends Controller
{
    // autonomous_remaining sütununun alabileceği en büyük değer.
    private const MAX_REMAINING = 255;

    // Otonom modu açık uygulamalar. Reddedilen geliştiricilerinkiler listelenmez.
    public function index(Request $request): View
    {
        $onlyRemaining = $request->boolean('remaining');
        $sortByRemaining = $request->query('sort') === 'remaining';

        $apps = App::with('developer')
            ->where('is_autonomous', true)
            ->whereHas('developer', fn ($query) => $query->where('status', User::STATUS_APPROVED))
            ->when($onlyRemaining, fn ($query) => $query->where('autonomous_remaining', '>', 0))
            // Kalana göre: en çok kalan üstte. Aksi halde döngüsü en eski olan üstte.
            ->when($sortByRemaining, fn ($query) => $query->orderByDesc('autonomous_remaining'))
            ->orderBy('autonomous_cycle_started_at')
            ->orderBy('id')
            ->get();

        return view('admin.autonomous.index', [
            'apps' => $apps,
            'onlyRemaining' => $onlyRemaining,
            'sortByRemaining' => $sortByRemaining,
            'maxRemaining' => self::MAX_REMAINING,
        ]);
    }

    // Kalan sayacı 1 azaltır, 1 artırır ya da girilen sayıya kurar.
    public function updateRemaining(Request $request, App $app): RedirectResponse
    {
        abort_unless($app->is_autonomous, 404);

        $data = $request->validate(
            [
                'action' => ['required', 'in:decrease,increase,set'],
                'remaining' => ['exclude_unless:action,set', 'required', 'integer', 'between:0,'.self::MAX_REMAINING],
            ],
            [
                'remaining.required' => 'Kalan bölüm sayısını girin.',
                'remaining.integer' => 'Kalan bölüm sayısı tam sayı olmalıdır.',
                'remaining.between' => 'Kalan bölüm sayısı 0 ile '.self::MAX_REMAINING.' arasında olmalıdır.',
            ]
        );

        // Koşullu sorgular sayacın sınır dışına çıkmasını engeller.
        match ($data['action']) {
            'decrease' => App::whereKey($app->id)
                ->where('autonomous_remaining', '>', 0)
                ->decrement('autonomous_remaining'),
            'increase' => App::whereKey($app->id)
                ->where('autonomous_remaining', '<', self::MAX_REMAINING)
                ->increment('autonomous_remaining'),
            'set' => App::whereKey($app->id)
                ->update(['autonomous_remaining' => $data['remaining']]),
        };

        $remaining = $app->refresh()->autonomous_remaining;

        return back()->with('status', "{$app->name}: kalan bölüm {$remaining}.");
    }

    // Bugünü 1. gün yapar ve sayacı haftalık sayıya yeniden kurar.
    public function newCycle(App $app): RedirectResponse
    {
        abort_unless($app->is_autonomous, 404);

        $app->startAutonomousCycle();
        $app->save();

        return back()->with('status', "{$app->name} için yeni döngü başlatıldı.");
    }
}
