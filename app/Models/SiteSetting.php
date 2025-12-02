<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'school_name',
        'school_short_name',
        'address',
        'vision',
        'mission',
        'schedule_info',
        'ppdb_info',
        'ppdb_whatsapp',
        'ppdb_form_url',
        'school_icon_path',
    ];
}
