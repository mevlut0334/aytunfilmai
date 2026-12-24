<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\ContentRequestImage;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContentRequestImageController extends Controller
{
    public function show(Request $request, ContentRequestImage $image): StreamedResponse
    {
        $developer = $request->user();
        $contentRequest = $image->contentRequest;

        // Yalnızca kendi açtığı ve hâlâ kendisine ait uygulamanın talebi. Aksi halde 404.
        abort_unless(
            $contentRequest->developer_id === $developer->id
                && $developer->apps()->whereKey($contentRequest->app_id)->exists(),
            404
        );

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        abort_unless($disk->exists($image->path), 404);

        return $disk->response($image->path, null, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
