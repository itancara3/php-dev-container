<?php

namespace App\Http\Controllers;

use App\Models\Orden as ModelsOrden;
use App\Models\OrdenDetalle;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Orden extends Controller
{
    use ApiResponse;

    public function crear(Request $request)
    {
        $dataOrden = $request->json()->all();

        $orden = ModelsOrden::create($dataOrden);

        return $this->successResponse($orden, 'Orden creada', 201);
    }

    public function agregarProductos(Request $request)
    {
        $idOrden = $request->route('idOrden');

        $dataOrdenDetalle = $request->json()->all();

        $ordenDetalle = [];

        // DB::transaction(() = {})
        DB::transaction(function () use ($idOrden, $dataOrdenDetalle) {
            foreach ($dataOrdenDetalle['productos'] as $producto) {
                $ordenDetalle[] = OrdenDetalle::create([
                    'orden_id' => $idOrden,
                    'producto_id' => $producto['producto_id'],
                    'cantidad' => $producto['cantidad'],
                    'precio_unitario' => $producto['precio_unitario'],
                ]);
            }
        });

        return $this->successResponse($ordenDetalle, 'Relacion creada', 201);
    }

    public function agregarProductoV2(Request $request)
    {

        $idOrden = $request->route('idOrden');

        $orden = ModelsOrden::find($idOrden);

        $dataOrdenDetalle = $request->json()->all();

        $ordenDetalle = [];

        foreach ($dataOrdenDetalle['productos'] as $producto) {
            $orden->productos()
                ->attach($producto['producto_id'],
                    [
                        'cantidad' => $producto['cantidad'],
                        'precio_unitario' => $producto['precio_unitario'],
                    ]
                );
        }

        return $this->successResponse($ordenDetalle, 'Relacion creada', 201);
    }
}
