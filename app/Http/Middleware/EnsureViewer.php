<?php

namespace App\Http\Middleware;

use App\Models\Viewer;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureViewer
{
    /**
     * Token sahibinin, geçerli uygulamaya ait bir izleyici olduğunu doğrular.
     * app.resolve ve auth:sanctum ile birlikte kullanılır.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $viewer = $request->user();
        $app = $request->attributes->get('app');

        if (! $viewer instanceof Viewer || ! $app || $viewer->app_id !== $app->id) {
            return response()->json([
                'code' => 'unauthenticated',
                'message' => 'Oturum geçersiz.',
            ], 401);
        }

        return $next($request);
    }
}
