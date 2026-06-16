<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'icon', 'sort_order'];
    
    public function exhibits()
    {
        return $this->hasMany(Exhibit::class);
    }
}