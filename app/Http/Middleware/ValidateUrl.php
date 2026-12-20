<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateUrl
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $url = $request->input('img_url');

        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return redirect('/')->with('error', 'La URL de la imagen no es válida.');
        }

        return $next($request);
    }
}