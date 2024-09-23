<?php

namespace App\Http\Controllers;

//use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LocalisationController extends Controller
{
    public function setLang($lang)
    {
        // Valider la langue
        if (in_array($lang, ['en', 'fr'])) {
            // Définir la langue dans la session
            Session::put('locale', $lang);
            App::setLocale($lang);
        }

        // Rediriger à la page précédente
        return redirect()->back()->with('lang', session::get('locale'));
    }
}
