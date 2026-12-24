<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CreditController extends Controller
{
    public function index(Request $request): View
    {
        // Yalnızca giriş yapan geliştiricinin kendi verisi: adresten ID alınmaz.
        $developer = $request->user();

        $transactions = $developer->creditTransactions()
            ->latest()
            ->orderByDesc('id')
            ->get();

        return view('developer.credits', [
            'balance' => $developer->creditBalance(),
            'transactions' => $transactions,
            'purchaseUrl' => Setting::get(Setting::PURCHASE_URL),
        ]);
    }
}
