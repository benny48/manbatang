<?php

// app/Models/Leader.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leader extends Model
{
    protected $fillable = [
        'name',
        'position',
        'sort_order',
        'is_visible',
        'photo_path',
        'parent_id',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
    ];

    // scope untuk yang tampil di publik
    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    public function parent()
    {
        return $this->belongsTo(Leader::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Leader::class, 'parent_id')
            ->orderBy('sort_order')
            ->orderBy('name');
    }

    // untuk eager load tree bertingkat
    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }
}

