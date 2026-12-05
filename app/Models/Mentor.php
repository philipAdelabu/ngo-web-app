<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Mentor extends Model {
    protected $fillable = ['name','title','company','country','photo','bio','linkedin_url','is_featured'];
    protected $casts = ['is_featured' => 'boolean'];
}