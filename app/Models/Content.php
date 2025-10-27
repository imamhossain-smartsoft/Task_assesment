<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    protected $fillable = [
        'module_id', 'title', 'type', 'content', 'external_link', 'file_path'
    ];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
