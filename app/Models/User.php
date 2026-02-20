<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'is_customer',
        'approval_status',
        'approved_at',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'approved_at' => 'datetime',
            'is_customer' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function packagesCreated()
    {
        return $this->hasMany(Package::class, 'created_by');
    }

    public function purchases()
    {
        return $this->hasMany(PackagePurchase::class, 'owner_id');
    }

    public function advertisements()
    {
        return $this->hasMany(Advertisement::class, 'owner_id');
    }

    public function submissions()
    {
        return $this->hasMany(AdvertisementSubmission::class, 'customer_id');
    }

    public function alerts()
    {
        return $this->hasMany(UserNotification::class);
    }
}
