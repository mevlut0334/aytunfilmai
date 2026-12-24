<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Episode;
use App\Models\Language;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ApprovedEpisodeController extends Controller
{
    // Onaylanmış ama henüz yayında olmayan bölümler, en son değişen en üstte.
    public function index(): View
    {
        $episodes = Episode::with(['app', 'season.series.translations', 'translations'])
            ->where('approval_status', Episode::APPROVAL_APPROVED)
            ->where('is_published', false)
            ->latest('updated_at')
            ->orderByDesc('id')
            ->get();

        return view('admin.approved.index', [
            'episodes' => $episodes,
            'language' => Language::where('is_default', true)->firstOrFail(),
        ]);
    }

    public function publish(Episode $episode): RedirectResponse
    {
        // Listede olmayan bir bölüm buradan yayınlanmaz; çift tıklama ikinci kez işlem yapmaz.
        if ($episode->approval_status !== Episode::APPROVAL_APPROVED || $episode->is_published) {
            return redirect()->route('admin.approved.index')
                ->withErrors(['episode' => 'Bu bölüm yayın beklemiyor.']);
        }

        // Bu alanlar fillable olmadığı için doğrudan atanır.
        $episode->is_published = true;
        // published_at yalnızca ilk yayında yazılır, sonradan değişmez.
        $episode->published_at ??= now();
        $episode->save();

        return redirect()->route('admin.approved.index')
            ->with('status', "{$episode->number}. bölüm yayına alındı.");
    }
}
