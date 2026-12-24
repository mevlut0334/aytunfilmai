<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\ContentRequest;
use App\Models\Episode;
use App\Models\Language;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EpisodeController extends Controller
{
    // Bir talebe teslim edilen bölümler.
    public function index(Request $request, ContentRequest $contentRequest): View
    {
        $this->authorizeRequest($request->user(), $contentRequest);

        $episodes = $contentRequest->episodes()
            ->with(['season', 'translations', 'videos.language'])
            ->get()
            ->sortBy([
                fn (Episode $a, Episode $b) => $a->season->number <=> $b->season->number,
                fn (Episode $a, Episode $b) => $a->number <=> $b->number,
            ]);

        return view('developer.requests.episodes', [
            'contentRequest' => $contentRequest,
            'episodes' => $episodes,
            'language' => Language::where('is_default', true)->firstOrFail(),
        ]);
    }

    public function approve(Request $request, Episode $episode): RedirectResponse
    {
        $contentRequest = $this->requestOf($request->user(), $episode);

        // Yalnızca "onay bekliyor" olan bölüm onaylanır; çift tıklama ikinci kez işlem yapmaz.
        $approved = Episode::whereKey($episode->id)
            ->where('approval_status', Episode::APPROVAL_PENDING)
            ->update([
                'approval_status' => Episode::APPROVAL_APPROVED,
                'revision_note' => null,
            ]);

        $redirect = redirect()->route('developer.requests.episodes', $contentRequest);

        if ($approved === 0) {
            return $redirect->withErrors(['episode' => 'Bu bölüm onay beklemiyor.']);
        }

        return $redirect->with('status', "{$episode->number}. bölüm onaylandı.");
    }

    public function requestRevision(Request $request, Episode $episode): RedirectResponse
    {
        $contentRequest = $this->requestOf($request->user(), $episode);

        $data = $request->validate(
            ['revision_note' => ['required', 'string', 'max:2000']],
            [
                'revision_note.required' => 'Revizyon notu zorunludur.',
                'revision_note.max' => 'Revizyon notu en fazla 2000 karakter olabilir.',
            ]
        );

        // Yalnızca "onay bekliyor" olan bölüm için revizyon istenebilir.
        $updated = Episode::whereKey($episode->id)
            ->where('approval_status', Episode::APPROVAL_PENDING)
            ->update([
                'approval_status' => Episode::APPROVAL_REVISION,
                'revision_note' => $data['revision_note'],
            ]);

        $redirect = redirect()->route('developer.requests.episodes', $contentRequest);

        if ($updated === 0) {
            return $redirect->withErrors(['episode' => 'Bu bölüm onay beklemiyor.']);
        }

        return $redirect->with('status', "{$episode->number}. bölüm için revizyon istendi.");
    }

    // Bölümün talebini döndürür. Talepsiz ya da başkasına ait bölümde 404.
    private function requestOf(User $developer, Episode $episode): ContentRequest
    {
        $contentRequest = $episode->contentRequest;

        abort_if($contentRequest === null, 404);

        $this->authorizeRequest($developer, $contentRequest);

        return $contentRequest;
    }

    // Yalnızca kendi açtığı ve hâlâ kendisine ait uygulamanın talebi. Aksi halde 404.
    private function authorizeRequest(User $developer, ContentRequest $contentRequest): void
    {
        abort_unless(
            $contentRequest->developer_id === $developer->id
                && $developer->apps()->whereKey($contentRequest->app_id)->exists(),
            404
        );
    }
}
