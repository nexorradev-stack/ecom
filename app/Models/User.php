<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for arrays.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Automatically hash password when setting.
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }

    public function wishlistItems()
{
    return $this->hasMany(\App\Models\Wishlist::class);
}

public function wishlistProducts()
{
    // convenience: directly products that are wished by user
    return $this->belongsToMany(\App\Models\Product::class, 'wishlists')->withTimestamps();
}
public function cartItems()
{
    return $this->hasMany(\App\Models\CartItem::class);
}
public function orders()
{
    return $this->hasMany(Order::class);
}


}
