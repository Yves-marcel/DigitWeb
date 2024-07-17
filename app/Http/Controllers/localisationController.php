<?php

namespace App\Http\Controllers;

//use Illuminate\Contracts\Session\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
/*class localisationController extends Controller
{ 
   public function setLang($locale){
    App::setLocale($locale);
    Session::put("locale", $locale);
    return redirect()->back();

   }
}*/

class LocalisationController extends Controller
{
    public function setLang($lang)
    {
        // Valider la langue
        if (in_array($lang, ['en', 'fr', 'sw'])) {
            // Définir la langue dans la session
            Session::put('locale', $lang);
            App::setLocale($lang);
        }
        
        // Rediriger à la page précédente
        return redirect()->back();
    }
}
