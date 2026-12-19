<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bnews extends Model
{
    protected $fillable = [
        'id',
        'news_id',
        'bull_id',
        'info',
        'created_at',
        'updated_at',
    ];
}
