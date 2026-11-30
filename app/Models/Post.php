<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    protected $table = 'posts';
    protected $primaryKey = 'id_post';
    public $timestamps = false;

    protected $fillable = [
        'title',
        'meta_title',
        'meta_description',
        'content',
        'id_post_category',
        'post_type',
        'id_user',
        'date_published',
        'status',
        'featured_image_path'
    ];

    // Relasi ke kategori
    public function category()
    {
        return $this->belongsTo(
            PostCategory::class,
            'id_post_category'
        );
    }

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(
            User::class,
            'id_user'
        );
    }

    // Relasi ke gallery
    public function gallery()
    {
        return $this->hasMany(
            PostGallery::class,
            'id_post'
        );
    }

    // Accessor gambar
    public function getImageAttribute()
    {
        return asset($this->featured_image_path);
    }

    // Relasi ke komentar
    public function comments()
    {
        return $this->hasMany(
            Comment::class,
            'id_post'
        );
    }

    // Mendapatkan nama parent category
    public function getParentCategoryNameAttribute()
    {
        if ($this->category && $this->category->parent) {
            return $this->category->parent->category_name;
        }

        return $this->category->category_name ?? 'Uncategorized';
    }

    // Mendapatkan ID parent category
    public function getParentCategoryIdAttribute()
    {
        if ($this->category && $this->category->parent) {
            return $this->category->parent->id_category;
        }

        return $this->category->id_category ?? null;
    }

    // Membuat slug dari judul
    public function getSlugAttribute()
    {
        return Str::slug($this->title);
    }

    // Mendapatkan URL halaman
    public function getPageUrlAttribute()
    {
        return route('page.show', $this->slug);
    }
}
