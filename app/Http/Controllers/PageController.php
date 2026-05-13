<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function contacts()
    {
        return view('contacts');
    }

    public function sendMail(Request $request)
    {
        $contactData = [
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
        ];

        Mail::to('test@example.com')->send(new ContactMail($contactData));

        return redirect()->route('contacts')->with('success', 'Messaggio inviato correttamente!');
    }
}