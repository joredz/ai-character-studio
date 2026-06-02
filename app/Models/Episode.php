<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Episode extends Model
{
    protected $fillable = [
        'story_id',
        'episode_number',
        'title',
        'script',
    ];

    public function story()
    {
        return $this->belongsTo(Story::class);
    }

    public function scenes()
    {
        return $this->hasMany(Scene::class)
            ->orderBy('scene_number');
    }
}
