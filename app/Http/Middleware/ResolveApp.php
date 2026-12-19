<?php

namespace App\Http\Middleware;

use App\Models\App;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveApp
{
    /**
     * X-App-Slug başlığından uygulamayı bulur ve geçerli uygulama olarak tutar.
     * Uygulamanın sahibi onaylı değilse içerik döndürülmez.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $slug = $request->header('X-App-Slug');

        $app = $slug ? App::where('slug', $slug)->first() : null;

        if (! $app) {
            return response()->json([
                'code' => 'app_not_found',
                'message' => 'Uygulama bulunamadı.',
            ], 404);
        }

        if (! $app->developer?->isApproved()) {
            return response()->json([
                'code' => 'app_unavailable',
                'message' => 'Uygulama şu anda hizmet vermiyor.',
            ], 403);
        }

        app()->instance('current_app', $app);
        $request->attributes->set('app', $app);

        return $next($request);
    }
}
