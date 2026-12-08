<?php

namespace App\Http\Controllers;

use App\Http\Requests\CrearProductoRequest;
use App\Models\Producto as ProductoModel;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

// use App\Models\Producto as ProductoModel;

class Producto extends Controller
{
    use ApiResponse;

    public function listar(Request $req)
    {
        $page = $req->query('page');
        $limit = $req->query('limit');
        $filter = $req->query('filter');

        $listaProducto = ProductoModel::all();

        return $this->successResponse($listaProducto);
    }

    public function mostrar(Request $req)
    {
        $idProducto = $req->route('id');

        $producto = ProductoModel::find($idProducto);

        return $this->successResponse($producto, 'Recuperado correctamente', 200);
    }

    public function crear(CrearProductoRequest $req)
    {
        $productoRequest = $req->json()->all();

        $producto = ProductoModel::create($productoRequest);

        return $this->successResponse($producto, 'Producto registrado correctament', 201);
    }

    public function actualizar(Request $req)
    {
        $idProducto = $req->route('id');

        $body = $req->json()->all();

        $producto = ProductoModel::where('id', $idProducto)
            ->update($body);

        return $this->successResponse($producto, 'Producto actualizado correctamente', 200);
    }

    public function cambiarEstado(Request $req)
    {
        $idProducto = $req->route('id');

        $activo = $req->json('activo');

        $producto = ProductoModel::where('id', $idProducto)
            ->update([
                'activo' => $activo,
            ]);

        return $this->successResponse($producto, 'Estado actualizado', 200);
    }

    public function eliminar(Request $req)
    {

        $idProducto = $req->route('id');

        ProductoModel::destroy($idProducto);

        return $this->successResponse(null, 'Eliminado correctamente', 200);
    }
}
