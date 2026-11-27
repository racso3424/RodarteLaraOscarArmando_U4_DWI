<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * Devuelve qué servidor de aplicaciones atendió la petición.
 * Sirve para demostrar el balanceo de cargas de Nginx.
 */
class ServidorController extends Controller
{
    public function __invoke(Request $request)
    {
        return response()->json([
            'servidor' => gethostname(),
            'ip_servidor' => $request->server('SERVER_ADDR'),
            'ip_cliente' => $request->ip(),
            'https' => $request->secure(),
            'hora' => now()->format('H:i:s'),
        ]);
    }
}
