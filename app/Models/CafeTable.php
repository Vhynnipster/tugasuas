<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CafeTable extends Model
{
    protected $fillable = [
        'cafe_id',
        'table_number',
        'identifier',
    ];

    public function cafe()
    {
        return $this->belongsTo(Cafe::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'cafe_table_id');
    }
}
