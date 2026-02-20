<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'created_by',
        'name',
        'level',
        'max_advertisements',
        'expiry_days',
        'price',
        'image_path',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function questions()
    {
        return $this->hasMany(PackageQuestion::class);
    }

    public function purchases()
    {
        return $this->hasMany(PackagePurchase::class);
    }

    public function advertisements()
    {
        return $this->hasMany(Advertisement::class);
    }
}
