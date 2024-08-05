<?php

namespace App\Tools;

use App\Models\Client;
use App\Models\Setting;
use App\Models\StudyCase;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;

class Website
{
    public static function partners()
    {
        return Cache::remember('partners', now()->addWeek(), function () {
            return Client::where('status', true)->get();
        });
    }

    public static function testimonials()
    {
        return Cache::remember('testimonials', now()->addWeek(), function () {
            return Testimonial::where('status', true)->orderBy('created_at', 'DESC')->limit(5)->get();
        });
    }

    public static function studycases()
    {
        $selectedLanguage = (Session::get('locale'));

        return StudyCase::where('status', 'published')->where('langue', $selectedLanguage)->orderBy('created_at', 'DESC')->limit(10)->get();
    }

    public static function settings()
    {
        return Cache::remember('settings', now()->addWeek(), function () {
            return Setting::all()->toArray();
        });
    }

    public static function getSetting($key, $settings)
    {
        $i = array_search($key, array_column($settings, 'key'));

        return $i !== false ? $settings[$i]['value'] : null;
    }
}
