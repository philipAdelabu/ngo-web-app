<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model {
    protected $fillable = ['title','slug','excerpt','body','cover_image','is_published','published_at'];
    protected $casts = ['is_published' => 'boolean','published_at' => 'datetime'];

    protected static function booted() {
        static::creating(function($p){
            $p->slug = $p->slug ?: Str::slug($p->title);
            $p->published_at = $p->published_at ?: now();
        });
    }
}