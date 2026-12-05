<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Program extends Model {
    protected $fillable = ['title','slug','icon','excerpt','description','image','is_active','order'];
    protected $casts = ['is_active' => 'boolean'];

    protected static function booted() {
        static::creating(fn($p) => $p->slug = $p->slug ?: Str::slug($p->title));
    }
}