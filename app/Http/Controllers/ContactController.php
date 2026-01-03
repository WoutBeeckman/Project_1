<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

// Contact pagina
class ContactController extends Controller
{
    // toont het formulier
    public function show()
    {
        return view('contact.contact');
    }

    // verwerkt het formulier
    public function submit(Request $request)
    {
        // Valideer
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        // Mail verzenden
        Mail::to('wout_beeckman@hotmail.be')
            ->send(new ContactMail($data));
        // Maar bedank pagina sturen
        return redirect('/bedankt');
    }
}
