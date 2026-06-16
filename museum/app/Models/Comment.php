<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['user_id', 'exhibit_id', 'veteran_id', 'content', 'status', 'likes'];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function exhibit()
    {
        return $this->belongsTo(Exhibit::class);
    }
}