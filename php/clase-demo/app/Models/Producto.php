<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Producto extends Model
{
    use SoftDeletes;

    protected $table = 'productos';

    protected $fillable = [
        'nombre',
        'categoria_id',
        'descripcion',
        'precio',
        'stock',
        'activo',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function ordenes(): BelongsToMany
    {
        return $this->belongsToMany(
            Orden::class,
            'orden_detalles',
            'producto_id',
            'orden_id'
        )->wherePivotNull('deleted_at')->withPivot([
            'id',
            'cantidad',
            'precio_unitario',
        ])->withTimestamps();
    }
}
