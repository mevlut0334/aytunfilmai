<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SuperAdminController extends Controller
{
    public function index(): View
    {
        $admins = User::where('role', User::ROLE_SUPER_ADMIN)
            ->latest()
            ->get();

        return view('admin.super-admins', ['admins' => $admins]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = new User();
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->password = $data['password'];
        $user->role = User::ROLE_SUPER_ADMIN;
        $user->status = User::STATUS_APPROVED;
        $user->save();

        return redirect()->route('admin.super-admins')->with('status', $user->name.' oluşturuldu.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->isSuperAdmin(), 404);

        if ($user->is($request->user())) {
            return back()->withErrors(['delete' => 'Kendi hesabınızı silemezsiniz.']);
        }

        $user->delete();

        return back()->with('status', $user->name.' silindi.');
    }
}
