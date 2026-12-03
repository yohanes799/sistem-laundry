<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'address',
    ];

    public function orders(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(Order::class);
}
}