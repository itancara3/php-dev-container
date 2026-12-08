<?php

namespace App\Http\Requests;

class CrearProductoRequest extends ApiFormRequest
{
    public function rules(): array
    {

        return [
            'nombre' => ['required', 'string', 'max:100'],
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'descripcion' => ['nullable', 'string'],
            'precio' => ['required', 'numeric', 'min:0'],
            'stock' => ['integer', 'min:0'],
            'activo' => ['boolean'],
        ];
    }

    public function messages()
    {
        return [
            'nombre.required' => 'El nombre es obligatorio',
            'categoria_id.exists' => 'La categoria no existe',
            'precio.min' => 'El precio no puede ser negativo',
        ];
    }
}
