<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'package_id',
        'question',
    ];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function answers()
    {
        return $this->hasMany(AdvertisementQuestionAnswer::class);
    }
}
