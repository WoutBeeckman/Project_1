<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // Voor aanmaken hash voor wachtwoord
use App\Models\NewsItem;

// Alle admin functionaliteiten
class AdminController extends Controller
{
    // Display dashboard (start van alle admin acties)
    public function dashboard()
    {
        // Check of user een admin is
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized');
        }

        // Alle users tonen
        $users = User::all();

        // Alle news items tonen
        $newsItems = NewsItem::orderBy('published_at', 'desc')->get();

        // Geef alles door aan dahsboard
        return view('admin.dashboard', compact('users', 'newsItems'));
    }

    // Admin rechten geven/afnemen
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

    // Nieuwe gebruiker maken (door admin)
    public function createUser()
    {
        // Is gebruiker een admin check
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized');
        }

        return view('admin.create_user');
    }

    // Opslagen nieuwe user/admin
    public function storeUser(Request $request)
    {
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized');
        }

        // Validatie
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'is_admin' => 'sometimes|boolean',
        ]);
        // Opslagen user
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'is_admin' => $data['is_admin'] ?? 0,
        ]);

        // Admin terugsturen naar dashboard
        return redirect()->route('admin.dashboard')->with('success', 'Nieuwe gebruiker/admin aangemaakt!');
    }

}
