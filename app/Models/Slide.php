<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    protected $fillable = ['title', 'content', 'image_path', 'is_pinned', 'order', 'is_active'];

    public function screens()
    {
        return $this->belongsToMany(Screen::class)->withTimestamps();
    }
}
