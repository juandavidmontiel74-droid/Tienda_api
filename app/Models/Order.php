<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id', 'metodo_pago'];

    // Relación muchos a muchos con Product a través de la tabla "oder_product"
    public function products()
    {
        return $this->belongsToMany(Product::class, 'oder_product')
                    ->withPivot('price', 'cantidad')
                    ->withTimestamps();
    }
}
