<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->isApproved()) {
            $message = $user->status === User::STATUS_REJECTED
                ? 'Başvurunuz onaylanmadı.'
                : 'Hesabınız onay bekliyor.';

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/giris')->withErrors(['email' => $message]);
        }

        return $next($request);
    }
}
