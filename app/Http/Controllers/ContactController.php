<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use App\Utils\Enum\Lang;

class ContactController extends Controller
{
    public function showForm()
    {

        return view('pages.contact');
    }

    public function sendEmail(Request $request)
    {
        $selectedLanguage = (Session::get('locale'));
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
            'subject' => 'required|string',
        ]);

        try {
            Mail::to('contact@paymetrust.net')->send(new ContactMail($validatedData));
            
            $messages = [
                Lang::FR->value => 'Votre message a été envoyé avec succès.',
                Lang::EN->value => 'Your message has been sent successfully.'
            ];

            if(isset($selectedLanguage)){
                $successMessage = $messages[$selectedLanguage] ?? $messages[Lang::FR->value];
            }
            

            return new JsonResponse(['success' => $successMessage]);

        } catch (\Exception $e) {
            Log::error('Échec de l\'envoi du mail : ' . $e->getMessage());
            return response()->json(['error' => 'Échec de l\'envoi du message. Veuillez réessayer plus tard.'], 500);
        }
    }
}
