<?php

namespace App\Http\Middleware;

use App\Models\Language;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveLanguage
{
    /**
     * Accept-Language başlığından dili seçer.
     * İstenen dil yoksa ya da pasifse varsayılan dil kullanılır.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $request->attributes->set('language', $this->resolve($request));

        return $next($request);
    }

    private function resolve(Request $request): ?Language
    {
        $languages = Language::where('is_active', true)->get();

        $byCode = $languages->keyBy(fn (Language $language) => strtolower($language->code));

        // Başlıktaki diller öncelik sırasıyla gelir.
        foreach ($request->getLanguages() as $requested) {
            $code = strtolower(str_replace('_', '-', $requested));

            // Önce birebir kod (pt-br), sonra ana dil (en-us için en).
            $match = $byCode->get($code) ?? $byCode->get(explode('-', $code)[0]);

            if ($match) {
                return $match;
            }
        }

        return $languages->firstWhere('is_default', true);
    }
}
