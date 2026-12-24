<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CardApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = (string) config('services.card_api_key');
        $given = (string) $request->header('X-API-KEY', '');

        if ($expected === '' || ! hash_equals($expected, $given)) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }

        return $next($request);
    }
}
