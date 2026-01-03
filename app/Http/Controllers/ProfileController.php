<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{

    public function show()
    {
        $user = auth()->user();
        return view('profiles.show', compact('user'));
    }
    /**
     * Toon het profiel bewerken scherm
     */
    public function edit()
    {
        $user = Auth::user(); // Haal de ingelogde gebruiker op
        return view('profiles.edit', compact('user'));
    }

    /**
     * Werk de profielgegevens bij
     */
    public function update(Request $request)
    {
        $user = Auth::user(); // Haal de ingelogde gebruiker op

        // Valideer alle velden
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|unique:users,username,' . $user->id,
            'birthday' => 'nullable|date',
            'personal_text' => 'nullable|string',
            'profile_photo' => 'nullable|image|max:2048', // max 2MB
        ]);

        // Als er een nieuwe profielfoto is geüpload, sla deze op
        if ($request->hasFile('profile_photo')) {
            // Verwijder oude foto als die bestaat
            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }

            // Sla nieuwe foto op en bewaar pad in $data
            $data['profile_photo'] = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        // Update de gebruiker met de gevalideerde data
        $user->update($data);

        // Redirect terug naar profielpagina met succesbericht
        return redirect()->route('profiles.show')->with('success', 'Profiel succesvol bijgewerkt!');
    }
}
