<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StudyCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class StudyCaseController extends Controller
{
    public function browse(){
        $products = Product::orderBy('name', 'ASC')->get();
        $items = Cache::remember('studycases_all', now()->addWeek(), function () {
            return StudyCase::where('status', 'published')->orderBy('created_at', 'DESC')->get();
        });
        return view('pages.studies-cases.index', compact('items', 'products'));
    }

    public function read($slug){
        try {
            $item = StudyCase::where('slug', $slug)->where('status', 'published')->first();
            dd($item, StudyCase::where('slug', $slug)->first(), $slug);
            $similars = StudyCase::where('slug', '!=', $slug)->where('status', 'published')->orderBy('created_at', 'DESC')->limit(3)->get();
            return view('pages.studies-cases.read', compact('item', 'similars'));
        } catch (\Throwable $th) {
            return redirect(route('/'));
        }
    }
}
