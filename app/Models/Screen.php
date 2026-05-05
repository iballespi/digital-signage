<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Screen extends Model
{
    protected $fillable = ['name', 'location', 'is_blocked', 'content_order'];

    public function slides()
    {
        return $this->belongsToMany(Slide::class)->withTimestamps();
    }
}
