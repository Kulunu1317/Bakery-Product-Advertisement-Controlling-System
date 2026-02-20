<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdvertisementQuestionAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'advertisement_id',
        'package_question_id',
        'answer',
    ];

    public function advertisement()
    {
        return $this->belongsTo(Advertisement::class);
    }

    public function question()
    {
        return $this->belongsTo(PackageQuestion::class, 'package_question_id');
    }
}
