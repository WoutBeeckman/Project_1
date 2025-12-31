<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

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
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        Mail::to('wout_beeckman@hotmail.be')
            ->send(new ContactMail($data));

        return redirect('/bedankt');
    }
}
