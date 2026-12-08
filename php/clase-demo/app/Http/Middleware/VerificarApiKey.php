<?php

namespace App\Http\Middleware;

use App\Traits\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarApiKey
{
    use ApiResponse;

    public function handle(Request $request, Closure $next): Response
    {

        if ($request->header('X-Api-Key') !== config('app.api_key')) {
            return $this->errorResponse('Api key no valida', 401);
        }

        return $next($request);
    }
}
