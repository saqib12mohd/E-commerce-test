<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
     use HasFactory;

    // Mass assignable fields
    protected $fillable = [
        'customer_name',
        'customer_email',
        'total_price',
    ];

    // Cast total_price to float
    protected $casts = [
        'total_price' => 'float',
    ];

    // Relationships
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
