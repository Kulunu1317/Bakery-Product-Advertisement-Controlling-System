<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Advertisement extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'package_id',
        'package_purchase_id',
        'product_category_type',
        'food_name',
        'company_name',
        'image_path',
        'manufacture_date',
        'product_price',
        'cash_only_discount',
        'location',
        'telephone_no',
        'status',
        'rejection_reason',
        'approved_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'manufacture_date' => 'date',
            'product_price' => 'decimal:2',
            'cash_only_discount' => 'boolean',
            'approved_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function purchase()
    {
        return $this->belongsTo(PackagePurchase::class, 'package_purchase_id');
    }

    public function questionAnswers()
    {
        return $this->hasMany(AdvertisementQuestionAnswer::class);
    }

    public function submissions()
    {
        return $this->hasMany(AdvertisementSubmission::class);
    }
}
