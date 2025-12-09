<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Prikaži sve korisnike
     */
    public function index(): View
    {
        $users = User::where('id', '!=', Auth::id())
            ->orderBy('name')
            ->get();

        return view('admin.users', compact('users'));
    }

    /**
     * Ažuriraj ulogu korisnika
     */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'role' => 'required|in:admin,nastavnik,student',
        ]);

        $user->update([
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users')
            ->with('success', __('messages.role_updated'));
    }
}
