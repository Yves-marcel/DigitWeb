<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class HelpdeskQuestion extends Model
{
    use HasFactory, HasSlug, HasUuids, SoftDeletes;

    protected $table = 'helpdesk_questions';

    protected $fillable = [
        'category_id',
        'slug',
        'title',
        'answer',
        'views',
        'order',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(HelpdeskCategory::class, 'category_id');
    }

    public function getSimilar()
    {
        return HelpdeskQuestion::where('id', '!=', $this->id)->where('category_id', $this->category_id)->where('status', true)->orderBy('order', 'DESC')->limit(5)->get();
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }
}
