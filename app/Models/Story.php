<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Story extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'summary',
        'genre',
        'story_text',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function characters()
    {
        return $this->belongsToMany(
            Character::class
        );
    }

    public function episodes()
    {
        return $this->hasMany(Episode::class)
            ->orderBy('episode_number');
    }
}
