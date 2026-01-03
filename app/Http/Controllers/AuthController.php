<?php
// Gebruikgemaakt van de voorbeeldoplossing voor Basic Auth van dit vak: https://github.com/EHB-MCT/back-end-exercises-basic-auth


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

// Register / Login / Logout worden hier behandeld
class AuthController extends Controller
{
    // Register form
    public function create() {
        return view('users.register');
    }

    // Opslaan user
    function store(Request $request)
    {
        // Valideer de input

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
        ]);

        // Valideer of email uniek is

        if (User::where('email', $request->get('email'))->first()) {
            return redirect()->back()->withErrors(['duplicate' => 'Email adres wordt al gebruikt.']);
        }

        // User opslaan
        $user = new User();
        $user->name = $request->get('name');
        $user->email = $request->get('email');
        $user->password = Hash::make($request->get('password'));
        $user->save();

        // User inloggen als alles successful is
        Auth::login($user);

        return redirect('/')->with('success', 'Account succesvol aangemaakt!');
    }

    // User inloggen
    public function login(request $request) {
        // Login form
        return view('users.login');
    }

    public function storeLogin(request $request) {
        // Check credentials
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Authenticate de user
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect('/')->with('success', 'Succesvol!');
        }

        // Unsuccessful login
        return back()
            ->withErrors(['email' => 'Username en passwoord combinatie is niet correct!'])
            ->withInput();
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalideer session en CRSF token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Je bent uitgelogd.');
    }



}
