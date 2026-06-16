<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Veteran extends Model
{
    protected $fillable = [
        'user_id',
        'last_name',
        'first_name',
        'patronymic',
        'birth_date',
        'death_date',
        'rank',
        'military_branch',
        'feat_description',
        'awards',
        'photo_url',
        'status'
    ];

    // Связь с пользователем, который добавил ветерана
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}