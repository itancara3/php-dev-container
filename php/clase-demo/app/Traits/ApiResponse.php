<?php

namespace App\Traits;

trait ApiResponse
{
    // Respuesta generica de controllador para respuestas exitosas.
    public function successResponse($data = null, $message = 'Ok', $statucCode = 200)
    {
        return response()
            ->json([
                'success' => true,
                'message' => $message,
                'data' => $data,
                'errors' => null,
            ], $statucCode);
    }

    /**
     * mmdwqm;ldmwq;ldqw
     * mdwqmkldwqmlkdmlkwqdwq
     * mdkwqmldwqmlkdmwlkq
     * dl;wqm;ldwq;l,d;wlq,d;lwq,;ldwqdw ,dl;wq,;ldwqdwq
     */
    public function errorResponse($message = '', $statucCode = 400, $errors = [])
    {
        return response()
            ->json([
                'success' => false,
                'message' => $message,
                'data' => null,
                'errors' => $errors,
            ], $statucCode);
    }
}
