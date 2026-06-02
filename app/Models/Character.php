<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Character extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'appearance_prompt',
        'reference_image',
        'expressions',
        'prompt_id',
        'status',
    ];

    protected $casts = [
        'expressions' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function stories()
    {
        return $this->belongsToMany(
            Story::class
        );
    }
}
