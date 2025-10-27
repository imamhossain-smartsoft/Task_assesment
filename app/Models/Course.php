<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title', 'category', 'description', 'level', 'price', 'feature_video'
    ];

    public function modules()
    {
        return $this->hasMany(Module::class);
    }
    public function contents()
    {
        return $this->hasManyThrough(Content::class, Module::class);
    }
}
