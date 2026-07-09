<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'cafe_id',
        'cafe_table_id',
        'status',
        'total_price',
    ];

    public function cafe()
    {
        return $this->belongsTo(Cafe::class);
    }

    public function table()
    {
        return $this->belongsTo(CafeTable::class, 'cafe_table_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
