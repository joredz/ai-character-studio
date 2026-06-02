<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scene extends Model
{
    protected $fillable = [
        'episode_id',
        'scene_number',
        'description',
        'image_prompt',
        'image_path',
        'prompt_id',
        'status',
    ];

    public function episode()
    {
        return $this->belongsTo(Episode::class);
    }
}
