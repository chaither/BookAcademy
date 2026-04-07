<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    protected $fillable = [
        'title', 
        'description', 
        'icon_svg', 
        'bg_color', 
        'text_color', 
        'sort_order', 
        'is_active'
    ];
}
