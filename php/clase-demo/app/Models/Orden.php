<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Orden extends Model
{
    //

    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(
            Producto::class,
            'orden_detalles',
            'orden_id',
            'producto_id',
        )->withPivot([
            'id',
            'cantidad',
            'precio_unitario',
        ])->withTimestamps();
    }
}
