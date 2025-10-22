<?php

namespace App\Models;

class Post extends Model
{
    protected static $table = 'posts';


    public function getSummaryAttribute()
    {
        return substr($this->body ?? '', 0, 50) . '...';
    }


    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = ucfirst($value);
    }
}
