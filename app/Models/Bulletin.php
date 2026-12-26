<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Log;
use App\Models\Bevent;
use App\Models\Bnews;

class Bulletin extends Model
{
    protected $fillable = [
        'number',
        'edito_text',
        'edito_title',
        'period',
        'huma',
        'rules',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'rules' => 'array',
    ];

    public function events(): BelongsToMany
    {
        return $this->BelongsToMany(Event::class, 'bulletin_event');
    }

    public function news(): BelongsToMany
    {
        return $this->BelongsToMany(News::class, 'bulletin_news');
    }

    protected static function booted() {

        static::creating(function (Bulletin $bulletin) {
            $bulletin->rules = [
                "--page-margin"=>"0",
                "--edito-content-fsize"=>"16px",
                "--edito-title-fsize"=>"18px",
                "--edito-content-botmargin"=>"0.4cm",
                "--edito-content-lheight" => "normal",
                "--article-img-isize"=>"150px",
                "--article-date-fsize"=>"1.4rem",
                "--article-place-fsize"=>"1.2rem",
                "--article-title-fsize"=>"23px",
                "--article-subtitle-fsize"=>"20px",
                "--article-info-fsize"=>"13px",
                "--article-info-lheight"=>"16px",
                "--article-info-botmargin"=>"5px",
                "--article-margin"=>"0.4cm",
                "--speaker-name-fsize"=>"30px",
                "--speaker-info-fsize"=>"12px",
                "--speaker-info-lheight"=>"15px"
            ];
            return true;
        });
    }
}
