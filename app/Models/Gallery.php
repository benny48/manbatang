<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image_path',
        'taken_at',
        'is_visible',
    ];

    protected $casts = [
        'taken_at' => 'date',
        'is_visible' => 'boolean',
    ];
}