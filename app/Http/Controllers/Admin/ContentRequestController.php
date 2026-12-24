<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentRequest;
use App\Models\ContentRequestImage;
use App\Models\CreditTransaction;
use App\Models\Episode;
use App\Models\Language;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContentRequestController extends Controller
{
    public function index(): View
    {
        $revision = fn ($query) => $query->where('approval_status', Episode::APPROVAL_REVISION);

        // İşlenen talepler ve revizyon bekleyen bölümü olan talepler, en yeni en üstte.
        $requests = ContentRequest::with([
            'app',
            'developer',
            'series.translations',
            'images',
            // Yalnızca revizyon istenen bölümler yüklenir.
            'episodes' => fn ($query) => $revision($query)->with(['season.series.translations'])->orderBy('number'),
        ])
            ->withCount('episodes')
            ->where(fn ($query) => $query
                ->where('status', ContentRequest::STATUS_PROCESSING)
                ->orWhereHas('episodes', $revision))
            ->latest()
            ->orderByDesc('id')
            ->get();

        return view('admin.requests.index', [
            'requests' => $requests,
            'language' => Language::where('is_default', true)->firstOrFail(),
        ]);
    }

    // Düzeltilen bölümü geliştiricinin onayına yeniden gönderir.
    public function resubmit(Episode $episode): RedirectResponse
    {
        $updated = Episode::whereKey($episode->id)
            ->where('approval_status', Episode::APPROVAL_REVISION)
            ->update(['approval_status' => Episode::APPROVAL_PENDING]);

        if ($updated === 0) {
            return redirect()->route('admin.requests.index')
                ->withErrors(['request' => 'Bu bölüm revizyon beklemiyor.']);
        }

        return redirect()->route('admin.requests.index')
            ->with('status', "{$episode->number}. bölüm tekrar onaya gönderildi.");
    }

    public function cancel(Request $request, ContentRequest $contentRequest): RedirectResponse
    {
        $refund = DB::transaction(function () use ($request, $contentRequest) {
            // Çift tıklamada hak iki kez iade edilmesin diye talep satırı kilitlenir.
            $locked = ContentRequest::whereKey($contentRequest->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== ContentRequest::STATUS_PROCESSING) {
                return null;
            }

            // status fillable olmadığı için doğrudan atanır.
            $locked->status = ContentRequest::STATUS_CANCELLED;
            $locked->save();

            // Yalnızca teslim edilmeyen bölümlerin hakkı iade edilir.
            $refund = max(0, $locked->episode_count - $locked->episodes()->count());

            if ($refund > 0) {
                $locked->creditTransactions()->create([
                    'developer_id' => $locked->developer_id,
                    'amount' => $refund,
                    'type' => CreditTransaction::TYPE_REQUEST,
                    'note' => 'Talep #'.$locked->id.' iptal iadesi',
                    'created_by' => $request->user()->id,
                ]);
            }

            return $refund;
        });

        if ($refund === null) {
            return redirect()->route('admin.requests.index')
                ->withErrors(['request' => 'Bu talep artık işlenmiyor, iptal edilemez.']);
        }

        return redirect()->route('admin.requests.index')
            ->with('status', "Talep iptal edildi, {$refund} bölüm hakkı iade edildi.");
    }

    public function image(ContentRequestImage $image): StreamedResponse
    {
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        abort_unless($disk->exists($image->path), 404);

        return $disk->response($image->path, null, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
