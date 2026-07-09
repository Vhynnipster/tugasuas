<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cafe extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'description',
        'logo',
        'address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    public function tables()
    {
        return $this->hasMany(CafeTable::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
