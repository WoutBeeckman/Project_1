<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // Voor aanmaken hash voor wachtwoord
use App\Models\NewsItem;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized');
        }

        $users = User::all();
        $newsItems = NewsItem::orderBy('published_at', 'desc')->get();
        return view('admin.dashboard', compact('users', 'newsItems'));
    }

    public function toggleAdmin(User $user)
    {
        // Niet je eigen rechten aanpassen
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Je moet zelf admin blijven');
        }

        // Maak admin/user
        $user->is_admin = !$user->is_admin;
        $user->save();

        return redirect()->back();
    }

    public function createUser()
    {
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized');
        }

        return view('admin.create_user');
    }

    public function storeUser(Request $request)
    {
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'is_admin' => 'sometimes|boolean',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'is_admin' => $data['is_admin'] ?? 0,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Nieuwe gebruiker/admin aangemaakt!');
    }

}
