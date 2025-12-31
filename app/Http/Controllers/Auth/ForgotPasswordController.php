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

class ForgotPasswordController extends Controller
{
// Show forgot password form
public function showForgotForm()
{
return view('auth.forgot-password');
}

// Handle sending reset email
public function sendResetLink(Request $request)
{
$request->validate(['email' => 'required|email']);

$user = User::where('email', $request->email)->first();
if (!$user) {
return back()->withErrors(['email' => 'No user found with that email']);
}

$token = Str::random(60);

DB::table('password_reset_tokens')->updateOrInsert(
['email' => $user->email],
['token' => $token, 'created_at' => Carbon::now()]
);

Mail::to($user->email)->send(new ResetPasswordMail($token));

return back()->with('status', 'Reset link sent to your email!');
}

// Show reset form
public function showResetForm($token)
{
return view('auth.reset-password', ['token' => $token]);
}

// Handle password update
public function resetPassword(Request $request)
{
$request->validate([
'token' => 'required',
'password' => 'required|confirmed|min:6',
]);

$record = DB::table('password_reset_tokens')->where('token', $request->token)->first();

if (!$record) {
return back()->withErrors(['token' => 'Invalid or expired token']);
}

$user = User::where('email', $record->email)->first();
$user->password = Hash::make($request->password);
$user->save();

// Delete token after reset
DB::table('password_reset_tokens')->where('email', $user->email)->delete();

return redirect('/login')->with('status', 'Password has been reset!');
}
}
