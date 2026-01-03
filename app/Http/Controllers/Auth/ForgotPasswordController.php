<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\ResetPasswordMail;
use App\Models\User;
use Carbon\Carbon;

// Class voor resetten van passwords met tokens
class ForgotPasswordController extends Controller
{
// Toont forgot password form
public function showForgotForm()
{
return view('auth.forgot-password');
}

// Stuurt request voor de passwoord link
public function sendResetLink(Request $request)
{

    // Email check
$request->validate(['email' => 'required|email']);

// Check of gebruiker met email bestaat
$user = User::where('email', $request->email)->first();
if (!$user) {
return back()->withErrors(['email' => 'Geen gebruiker gevonden met dit email adres.']);
}

// Reset token generator
$token = Str::random(60);


// Token in de data base opslagen/updaten
DB::table('password_reset_tokens')->updateOrInsert(
['email' => $user->email],
['token' => $token, 'created_at' => Carbon::now()]
);

// Email verzenden
Mail::to($user->email)->send(new ResetPasswordMail($token));



return back()->with('status', 'Reset link verzonden!');
}

// Toon reset form (email, password, bevestiging)
public function showResetForm($token)
{
    // Geef de resettoken mee
return view('auth.reset-password', ['token' => $token]);
}

// Password update
public function resetPassword(Request $request)
{

    // Check token en nieuw passwoord
$request->validate([
'token' => 'required',
'password' => 'required|confirmed|min:6',
]);

// Check token van de DB
$record = DB::table('password_reset_tokens')->where('token', $request->token)->first();

// Token niet OK
if (!$record) {
return back()->withErrors(['token' => 'Invalid or expired token']);
}

// Zoek user<>email combo
$user = User::where('email', $record->email)->first();
// Hashes en password updaten
$user->password = Hash::make($request->password);
$user->save();

// Verwijder token, zodat die niet meermaals gebruikt kan worden
DB::table('password_reset_tokens')->where('email', $user->email)->delete();

// Terug naar home page
return redirect('/login')->with('status', 'Password has been reset!');
}
}
