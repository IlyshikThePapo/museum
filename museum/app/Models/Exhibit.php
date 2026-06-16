<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exhibit extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'short_description', 
        'category_id', 'battle_id', 'year', 'origin_place', 
        'storage_location', 'photos', 'views_count', 'is_published'
    ];
    
    // Связь с категорией
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
  public function comments()
    {
        return $this->hasMany(Comment::class)->where('status', 'approved');
    }
    // Связь со сражением (если есть)
    public function battle()
    {
        return $this->belongsTo(Battle::class);
    }
}