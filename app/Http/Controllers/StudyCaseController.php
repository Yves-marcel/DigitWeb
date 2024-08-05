<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StudyCase;
use Illuminate\Support\Facades\Session;


class StudyCaseController extends Controller
{
    public function browse()
    {
        $selectedLanguage=(Session::get('locale'));

        $products = Product::where('langue', $selectedLanguage)->orderBy('name', 'ASC')->get();
        $items = StudyCase::where('status', 'published') ->where('langue', $selectedLanguage)->orderBy('created_at', 'DESC')->get();

        return view('pages.studies-cases.index', compact('items', 'products'));
    }

    public function read($slug)
    {
        $selectedLanguage=(Session::get('locale'));
        try {
            $item = StudyCase::where('slug', $slug)->where('status', 'published')->first();
            $similars = StudyCase::where('slug', '!=', $slug)->where('status', 'published')->where('langue', $selectedLanguage)->orderBy('created_at', 'DESC')->limit(3)->get();

            return view('pages.studies-cases.read', compact('item', 'similars'));
        } catch (\Throwable $th) {
            return redirect(route('/'));
        }
    }
    
}



