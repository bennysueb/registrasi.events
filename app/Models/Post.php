<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Image\Enums\Fit;

class Post extends Model implements HasMedia
{
    use HasFactory, HasTranslations, InteractsWithMedia;

    public $translatable = ['title', 'content'];

    protected $fillable = [
        'title',
        'slug',
        'user_id',
        'category_id',
        'subcategory_id',
        'type',
        'content',
        'media_url',
        'source_name',
        'source_url',
        'source_favicon_url',
        'visibility_options',
        'seo_meta',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'visibility_options' => 'array',
        'seo_meta' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function subcategory()
    {
        return $this->belongsTo(Category::class, 'subcategory_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(100)
            ->height(100)
            ->fit(Fit::Crop, 100, 100);

        $this->addMediaConversion('card-banner')
            ->width(400)
            ->height(250)
            ->fit(Fit::Crop, 400, 250);

        $this->addMediaConversion('page-banner')
            ->width(900)
            ->height(600)
            ->fit(Fit::Crop, 900, 600);
    }
}
