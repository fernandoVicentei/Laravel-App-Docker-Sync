<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-API-KEY') ?? 
                 $request->header('Authorization') ?? 
                 $request->query('api_key') ?? 
                 $request->query('key');
        //$apiKey = $request->header('X-API-KEY') || $request->get('api_key');
        $validKey = env('APP_API_KEY');

        if ($apiKey !== $validKey) {
            return response()->json([
                'error' => 'Unauthorized',
                'message' => 'Invalid API key'
            ], 401);
        }

        return $next($request);
    }
}
