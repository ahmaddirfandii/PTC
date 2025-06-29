<?php

// File: app/Http/Middleware/VerifyDisnakerApiKey.php
// (Tidak ada perubahan, sama seperti sebelumnya)
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyDisnakerApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-API-KEY');
        $validApiKey = env('DISNAKER_API_KEY');

        if (!$apiKey || $apiKey !== $validApiKey) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized. API Key tidak valid atau tidak ditemukan.',
            ], 401);
        }

        return $next($request);
    }
}
