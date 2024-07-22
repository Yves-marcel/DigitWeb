<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    public function showForm(){
        return view('pages.contact');
    }
    public function sendEmail(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
            'subject'=>'required|string',
        ]);
        $details = [
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
            'subject'=>$request->subject,
        ];

        Mail::to('yves.mangoua@paymetrust.net')->send(new ContactMail($validatedData));

        return new JsonResponse(['success' => 'Votre message a été envoyé avec succès.']);
    
        
    }
    //
}
