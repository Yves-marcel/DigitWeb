<?php

use App\Http\Controllers\localisationController;
use App\Http\Controllers\StudyCaseController;
use App\Http\Controllers\ContactController;
use App\Models\StudyCase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('paymetrust');
})->name('/');

Route::get('contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('studies-cases', [StudyCaseController::class, 'browse'])->name('studies-cases');
Route::get('studies-cases/{slug}', [StudyCaseController::class, 'read'])->name('studies-cases.read');


Route::get('ressources-graphique', function () {
    return view('pages.ressources');
})->name('ressources');

Route::prefix('products')->group(function () {
    Route::get('paiement-en-ligne', function () {
        return view('pages.products.payment');
    })->name('products.payment');

    Route::get('transfers', function () {
        return view('pages.products.transfers');
    })->name('products.transfers');
});

Route::get('pricing', function () {
    return view('pages.pricing');
})->name('pricing');

Route::get('about', function () {
    return view('pages.about');
})->name('about');

Route::prefix('terms')->group(function () {
    Route::get('conditions-generales', function () {
        return view('pages.terms.conditions-generales');
    })->name('terms.cgu');

    Route::get('politique-confidentialite', function () {
        return view('pages.terms.politique-confidentialite');
    })->name('terms.politique');

    Route::get('mentions-legales', function () {
        return view('pages.terms.mentions-legales');
    })->name('terms.mentions');

    Route::get('cookies', function () {
        return view('pages.terms.cookies');
    })->name('terms.cookies');
});
Route::get('contactez-nous', function(){
    return view(('pages/contact'));

})->name('contact');


Route::get('deep', function () {
    Artisan::call('optimize:clear');
    Artisan::call('storage:link');
    Artisan::call('route:cache');
});

Route::get('install', function () {
    Artisan::call('migrate:fresh --seed');
});

//Localisation
Route::get("/locale/{lang}", [localisationController::class, 'setLang'])->name('setLang');
//Envoie de Mai
Route::get('contact', [ContactController::class, 'showForm'])->name('contact.form');
Route::post('contact', [ContactController::class, 'sendEmail'])->name('contact.send');
Route::get('sendmail',function(){
    return view('emails.contacts');
});
