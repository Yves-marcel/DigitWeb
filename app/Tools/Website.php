<?php

namespace App\Tools;

use App\Models\Client;
use App\Models\StudyCase;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Cache;

class Website
{
    public static function partners() {
        return Cache::remember('partners', now()->addWeek(), function () {
            return Client::where('status', true)->get();
        });
    }

    public static function testimonials() {
        return Cache::remember('testimonials', now()->addWeek(), function () {
            return Testimonial::where('status', true)->orderBy('created_at', 'DESC')->limit(5)->get();
        });
    }

    public static function studycases() {
        return Cache::remember('studycases', now()->addWeek(), function () {
            return StudyCase::where('status', 'published')->orderBy('created_at', 'DESC')->limit(10)->get();
        });
    }
}
