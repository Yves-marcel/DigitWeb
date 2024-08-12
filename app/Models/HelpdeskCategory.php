<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class HelpdeskCategory extends Model
{
    use HasFactory, HasSlug, HasUuids, SoftDeletes;

    protected $table = 'helpdesk_categories';

    protected $fillable = [
        'slug',
        'name',
        'description',
        'views',
        'order',
        'status',
    ];

    public function getFaqByCategoryId()
    {
        return HelpdeskQuestion::where('category_id', $this->category_id)->where('status', true)->orderBy('order', 'DESC')->limit(5)->get();
    }

    public function countFaqByCategoryId()
    {
        return HelpdeskQuestion::where('category_id', $this->category_id)->where('status', true)->orderBy('order', 'DESC')->count();
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }
}
