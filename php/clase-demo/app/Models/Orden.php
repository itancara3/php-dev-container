<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Orden extends Model
{
    protected $table = 'ordenes';

    protected $fillable = [
        'fecha',
        'estado',
    ];

    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(
            Producto::class,
            'orden_detalles',
            'orden_id',
            'producto_id',
        )->wherePivotNull('deleted_at')->withPivot([
            'id',
            'cantidad',
            'precio_unitario',
        ])->withTimestamps();
    }
}
