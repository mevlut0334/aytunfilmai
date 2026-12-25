<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\App;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppController extends Controller
{
    /**
     * Geliştiricinin yalnızca kendi uygulamaları.
     */
    public function index(Request $request): View
    {
        $apps = $request->user()->apps()->latest()->get();

        return view('developer.apps', ['apps' => $apps]);
    }

    /**
     * Direkt yayın ayarını açar ya da kapatır.
     */
    public function toggleDirectPublish(Request $request, App $app): RedirectResponse
    {
        // Başkasının uygulaması için 404.
        abort_unless($app->developer_id === $request->user()->id, 404);

        // Alan fillable olmadığı için doğrudan atanır.
        $app->direct_publish = ! $app->direct_publish;
        $app->save();

        $message = $app->direct_publish
            ? "{$app->name} için direkt yayın açıldı."
            : "{$app->name} için direkt yayın kapatıldı.";

        return redirect()->route('developer.apps')->with('status', $message);
    }

    /**
     * Otonom modu açar, günceller ya da kapatır.
     */
    public function updateAutonomous(Request $request, App $app): RedirectResponse
    {
        abort_unless($app->developer_id === $request->user()->id, 404);

        $enable = $request->boolean('is_autonomous');

        // Kapatırken sayı ve not olduğu gibi saklanır.
        if (! $enable) {
            $app->is_autonomous = false;
            $app->save();

            return redirect()->route('developer.apps')
                ->with('status', "{$app->name} için otonom mod kapatıldı.");
        }

        $data = $request->validate(
            [
                'weekly_count' => ['required', 'integer', 'between:1,'.App::MAX_WEEKLY_EPISODES],
                'note' => ['nullable', 'string', 'max:5000'],
            ],
            [
                'weekly_count.required' => 'Haftalık bölüm sayısını seçin.',
                'weekly_count.integer' => 'Haftalık bölüm sayısı geçersiz.',
                'weekly_count.between' => 'Haftalık bölüm sayısı 1 ile '.App::MAX_WEEKLY_EPISODES.' arasında olmalıdır.',
                'note.max' => 'Not en fazla 5000 karakter olabilir.',
            ]
        );

        $count = (int) $data['weekly_count'];
        $wasEnabled = $app->is_autonomous;

        // Mod yeni açıldıysa ya da sayı değiştiyse yeni döngü başlar.
        $newCycle = ! $wasEnabled || $app->autonomous_weekly_count !== $count;

        $app->is_autonomous = true;
        $app->autonomous_weekly_count = $count;
        $app->autonomous_note = $data['note'] ?? null;

        if ($newCycle) {
            $app->startAutonomousCycle();
        }

        $app->save();

        $message = $wasEnabled
            ? "{$app->name} için otonom mod güncellendi."
            : "{$app->name} için otonom mod açıldı.";

        return redirect()->route('developer.apps')->with('status', $message);
    }
}
