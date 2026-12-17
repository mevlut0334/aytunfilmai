<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DeveloperApplicationController extends Controller
{
    public function index(): View
    {
        $applications = User::where('role', User::ROLE_DEVELOPER)
            ->where('status', User::STATUS_PENDING)
            ->latest()
            ->get();

        return view('admin.applications', ['applications' => $applications]);
    }

    public function developers(): View
    {
        $developers = User::where('role', User::ROLE_DEVELOPER)
            ->whereIn('status', [User::STATUS_APPROVED, User::STATUS_REJECTED])
            ->latest()
            ->get();

        return view('admin.developers', [
            'approved' => $developers->where('status', User::STATUS_APPROVED),
            'rejected' => $developers->where('status', User::STATUS_REJECTED),
        ]);
    }

    public function approve(User $user): RedirectResponse
    {
        abort_unless($user->isDeveloper(), 404);

        $user->status = User::STATUS_APPROVED;
        $user->save();

        return back()->with('status', $user->name.' onaylandı.');
    }

    public function reject(User $user): RedirectResponse
    {
        abort_unless($user->isDeveloper(), 404);

        $user->status = User::STATUS_REJECTED;
        $user->save();

        return back()->with('status', $user->name.' reddedildi.');
    }
}
