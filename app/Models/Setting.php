<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $table = 'setting';

    protected $fillable = [
        'navs', 'slider', 'quick-box', 'aboutus'
    ];

    protected $casts = [
        'navs' => 'array',
        'slider' => 'array',
        'quick-box' => 'array',
    ];
}
