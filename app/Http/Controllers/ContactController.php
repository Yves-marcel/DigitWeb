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
            if ($selectedLanguage ===Lang::FR->value) {
                return new JsonResponse(['success' => 'Votre message a été envoyé avec succès.']);
            } elseif ($selectedLanguage ===Lang::EN->value) {
                return new JsonResponse(['success' => 'Your message has been sent successfully.']);

            }

        } catch (\Exception $e) {
            Log::error('Échec de l\'envoi du mail : '.$e->getMessage());

            if ($selectedLanguage ===Lang::FR->value) {
                return new JsonResponse(['error' => 'Une erreur est survenue lors de l\'envoi de votre message. Veuillez réessayer plus tard.'], 500);

            } elseif ($selectedLanguage ===Lang::EN->value) {
                return new JsonResponse(['error' => 'An error occured while sending your message. Please try again later.'], 500);

            }

        }
    }
}
