<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdvertisementSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'advertisement_id',
        'customer_id',
        'submission_data',
    ];

    protected function casts(): array
    {
        return [
            'submission_data' => 'array',
        ];
    }

    public function advertisement()
    {
        return $this->belongsTo(Advertisement::class);
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
}
