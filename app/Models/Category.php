<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Category extends Model
{
    use HasFactory, HasTranslations;

    public $translatable = ['name'];
    protected $fillable = ['name', 'slug', 'parent_id'];

    // Relasi ke parent (untuk sub-kategori)
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Relasi ke children (untuk kategori utama)
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Relasi ke posts
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
