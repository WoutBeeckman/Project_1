<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class ProfileController extends Controller
{
    // Bekijken profiel
    public function show(User $user)
    {
        $user = auth()->user();
        return view('profiles.show', compact('user'));
    }

    // Eigen profiel bewerken
    public function edit()
    {
        $user = Auth::user();
        return view('profiles.edit', compact('user'));
    }

    // Opslagen profiel
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['nullable', 'string', 'max:255'],
            'birthday' => ['nullable', 'date'],
            'profile_photo' => ['nullable', 'string', 'max:255'],
            'personal_text' => 'nullable|string|max:1000',
        ]);

        $user->update($validated);

        return redirect()->route('profile.show', $user)->with('success', 'Profiel bijgewerkt!');
    }

    public function updateFile(Request $request)
    {
        $request->validate([
            'personal_file' => 'required|image|max:2048', // max 2MB
        ]);

        $user = auth()->user();

        if ($request->hasFile('personal_file')) {
            $file = $request->file('personal_file');

            // Geef een unieke naam
            $filename = time() . '_' . $file->getClientOriginalName();

            // Sla het bestand op in database/profile_photos
            $destinationPath = public_path('profile_photos');
            $file->move($destinationPath, $filename);

            // Sla het pad op in de DB
            $user->profile_photo = 'profile_photos/' . $filename;
            $user->save();
        }

        return redirect()->back()->with('success', 'Profielfoto geüpload!');
    }
}
