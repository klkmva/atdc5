<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bevent extends Model
{
    protected $fillable = [
        'id',
        'bull_id',
        'event_id',
        'info',
        'created_at',
        'updated_at',
    ];
}
