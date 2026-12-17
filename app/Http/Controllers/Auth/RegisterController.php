<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegisterController extends Controller
{
    private const COUNTRY_CODES = [
        '+90' => 'Türkiye (+90)',
        '+49' => 'Almanya (+49)',
        '+31' => 'Hollanda (+31)',
        '+33' => 'Fransa (+33)',
        '+44' => 'Birleşik Krallık (+44)',
        '+1' => 'ABD / Kanada (+1)',
        '+994' => 'Azerbaycan (+994)',
        '+357' => 'Kıbrıs (+357)',
    ];

    public function create(): View
    {
        return view('auth.register', ['countryCodes' => self::COUNTRY_CODES]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'country_code' => ['required', Rule::in(array_keys(self::COUNTRY_CODES))],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms' => ['accepted'],
        ]);

        $digits = ltrim(preg_replace('/\D+/', '', $data['phone']), '0');

        if (strlen($digits) < 6 || strlen($digits) > 12) {
            return back()
                ->withErrors(['phone' => 'Geçerli bir telefon numarası girin.'])
                ->withInput();
        }

        $user = new User();
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->phone = $data['country_code'].$digits;
        $user->password = $data['password'];
        $user->role = User::ROLE_DEVELOPER;
        $user->status = User::STATUS_PENDING;
        $user->terms_accepted_at = now();
        $user->save();

        return redirect('/giris')->with('status', 'Başvurunuz alındı. Hesabınız onaylandığında giriş yapabilirsiniz.');
    }
}
