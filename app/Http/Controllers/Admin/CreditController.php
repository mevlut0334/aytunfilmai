<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CreditTransaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CreditController extends Controller
{
    public function show(User $user): View
    {
        abort_unless($user->isDeveloper(), 404);

        $transactions = $user->creditTransactions()
            ->with('creator')
            ->latest()
            ->orderByDesc('id')
            ->get();

        return view('admin.credits.show', [
            'developer' => $user,
            'balance' => $user->creditBalance(),
            'transactions' => $transactions,
        ]);
    }

    public function store(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->isDeveloper(), 404);

        $data = $request->validate([
            'direction' => ['required', 'in:add,subtract'],
            'amount' => ['required', 'integer', 'between:1,1000'],
            'type' => ['required', 'in:'.CreditTransaction::TYPE_PURCHASE.','.CreditTransaction::TYPE_MANUAL],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            'direction.required' => 'İşlem seçin.',
            'direction.in' => 'Seçilen işlem geçersiz.',
            'amount.required' => 'Miktar zorunludur.',
            'amount.integer' => 'Miktar tam sayı olmalıdır.',
            'amount.between' => 'Miktar 1 ile 1000 arasında olmalıdır.',
            'type.required' => 'Tür seçin.',
            'type.in' => 'Seçilen tür geçersiz.',
            'note.max' => 'Not en fazla 500 karakter olabilir.',
        ]);

        $isSubtract = $data['direction'] === 'subtract';

        if ($isSubtract && $data['type'] !== CreditTransaction::TYPE_MANUAL) {
            return back()
                ->withErrors(['type' => 'Düşme işlemi yalnızca "Manuel düzeltme" türünde yapılabilir.'])
                ->withInput();
        }

        $amount = $isSubtract ? -(int) $data['amount'] : (int) $data['amount'];

        $saved = DB::transaction(function () use ($request, $user, $data, $amount) {
            // Aynı anda gelen iki işlem bakiyeyi eksiye düşüremesin diye geliştirici satırı kilitlenir.
            User::whereKey($user->id)->lockForUpdate()->first();

            if ($user->creditBalance() + $amount < 0) {
                return false;
            }

            $user->creditTransactions()->create([
                'amount' => $amount,
                'type' => $data['type'],
                'note' => $data['note'] ?? null,
                'created_by' => $request->user()->id,
            ]);

            return true;
        });

        if (! $saved) {
            return back()
                ->withErrors(['amount' => 'Bakiye 0\'ın altına inemez.'])
                ->withInput();
        }

        return redirect()->route('admin.credits.show', $user)->with('status', 'Bakiye güncellendi.');
    }
}
